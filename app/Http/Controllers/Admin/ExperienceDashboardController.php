<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExperienceDashboardController extends Controller
{
    public function dashboard(): JsonResponse
    {
        if (!Schema::hasTable('experience_bookings') || !Schema::hasTable('experiences')) {
            return response()->json([
                'error' => 'Experience module tables not found',
            ], 400);
        }

        $now = now();
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        $sevenDaysStart = $now->copy()->subDays(6)->startOfDay();
        $thirtyDaysStart = $now->copy()->subDays(29)->startOfDay();

        $todayRevenue = DB::table('experience_bookings')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$todayStart, $todayEnd])
            ->sum('total');

        $todayPaidBookings = DB::table('experience_bookings')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$todayStart, $todayEnd])
            ->count();

        $sevenDayRevenue = DB::table('experience_bookings')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$sevenDaysStart, $todayEnd])
            ->sum('total');

        $activeExperiences = DB::table('experiences')->where('status', 'published')->count();
        $pendingApprovals = DB::table('experiences')->where('status', 'pending_approval')->count();

        $conversionRate = 0.0;
        if (Schema::hasTable('experience_user_events')) {
            $openDetails = DB::table('experience_user_events')
                ->where('event_type', 'open_details')
                ->where('created_at', '>=', $sevenDaysStart)
                ->count();
            $payments = DB::table('experience_user_events')
                ->where('event_type', 'payment_success')
                ->where('created_at', '>=', $sevenDaysStart)
                ->count();
            $conversionRate = $openDetails > 0 ? round(($payments / $openDetails) * 100, 2) : 0.0;
        }

        $revenueTrend = [];
        $trendRows = DB::select(
            "select d::date as date,
                    coalesce(sum(b.total), 0) as revenue,
                    coalesce(count(b.id), 0) as paid_bookings
             from generate_series(:start::date, :end::date, interval '1 day') d
             left join experience_bookings b
               on b.status = 'paid'
              and b.paid_at::date = d::date
             group by d
             order by d",
            [
                'start' => $thirtyDaysStart->toDateString(),
                'end' => $todayEnd->toDateString(),
            ]
        );
        foreach ($trendRows as $row) {
            $revenueTrend[] = [
                'date' => $row->date,
                'revenue' => (float) $row->revenue,
                'paid_bookings' => (int) $row->paid_bookings,
            ];
        }

        $funnel = [
            'view_card' => 0,
            'open_details' => 0,
            'start_booking' => 0,
            'payment_success' => 0,
        ];
        if (Schema::hasTable('experience_user_events')) {
            $funnelRows = DB::table('experience_user_events')
                ->select('event_type', DB::raw('count(*) as cnt'))
                ->whereIn('event_type', array_keys($funnel))
                ->where('created_at', '>=', $sevenDaysStart)
                ->groupBy('event_type')
                ->get();
            foreach ($funnelRows as $row) {
                $funnel[$row->event_type] = (int) $row->cnt;
            }
        }

        $topExperiences = DB::select(
            "select e.id,
                    e.title,
                    v.business_name as vendor,
                    coalesce(sum(case when b.status = 'paid' then b.total else 0 end), 0) as revenue,
                    coalesce(sum(case when b.status = 'paid' then 1 else 0 end), 0) as paid_bookings,
                    case when count(b.id) > 0
                        then round(sum(case when b.status in ('cancelled','refunded') then 1 else 0 end)::decimal / count(b.id) * 100, 2)
                        else 0 end as cancellation_rate
             from experiences e
             join vendors v on v.id = e.vendor_id
             left join experience_bookings b
               on b.experience_id = e.id
              and b.created_at >= :start
             group by e.id, e.title, v.business_name
             order by revenue desc
             limit 5",
            ['start' => $sevenDaysStart]
        );

        $vendorPerformance = DB::select(
            "select v.id,
                    v.business_name as vendor,
                    coalesce(sum(case when b.status = 'paid' then b.total else 0 end), 0) as revenue,
                    coalesce(sum(case when b.status = 'paid' then 1 else 0 end), 0) as bookings,
                    case when count(b.id) > 0
                        then round(sum(case when b.status in ('cancelled','refunded') then 1 else 0 end)::decimal / count(b.id) * 100, 2)
                        else 0 end as cancellation_rate
             from vendors v
             left join experience_bookings b
               on b.vendor_id = v.id
              and b.created_at >= :start
             group by v.id, v.business_name
             order by revenue desc
             limit 5",
            ['start' => $thirtyDaysStart]
        );

        $pendingList = DB::table('experiences')
            ->where('status', 'pending_approval')
            ->select('id', 'title')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $highCancellation = DB::select(
            "select e.id,
                    e.title,
                    round(sum(case when b.status in ('cancelled','refunded') then 1 else 0 end)::decimal / count(b.id) * 100, 2) as cancellation_rate
             from experiences e
             join experience_bookings b on b.experience_id = e.id
             where b.created_at >= :start
             group by e.id, e.title
             having count(b.id) >= 5 and sum(case when b.status in ('cancelled','refunded') then 1 else 0 end)::decimal / count(b.id) > 0.20
             order by cancellation_rate desc
             limit 5",
            ['start' => $thirtyDaysStart]
        );

        $lowRatings = [];
        if (Schema::hasTable('experience_user_events')) {
            $lowRatings = DB::select(
                "select e.id,
                        e.title,
                        round(avg(ev.rating_value)::numeric, 2) as avg_rating
                 from experience_user_events ev
                 join experiences e on e.id = ev.experience_id
                 where ev.event_type = 'rate'
                   and ev.rating_value is not null
                   and ev.created_at >= :start
                 group by e.id, e.title
                 having count(ev.id) >= 5 and avg(ev.rating_value) < 3
                 order by avg_rating asc
                 limit 5",
                ['start' => $thirtyDaysStart]
            );
        }

        $slotsAlmostFull = [];
        if (Schema::hasTable('experience_slots')) {
            $slotsAlmostFull = DB::select(
                "select s.id,
                        e.title,
                        s.start_at,
                        s.capacity_total,
                        s.capacity_booked,
                        round((s.capacity_booked::decimal / nullif(s.capacity_total, 0)) * 100, 2) as booked_percent
                 from experience_slots s
                 join experiences e on e.id = s.experience_id
                 where s.status = 'open'
                   and s.start_at > :now
                   and s.capacity_total > 0
                   and (s.capacity_booked::decimal / s.capacity_total) >= 0.8
                 order by booked_percent desc
                 limit 5",
                ['now' => $now]
            );
        }

        $profileCompletion = [
            'completion_rate' => 0.0,
            'completed_count' => 0,
            'total_users' => 0,
            'most_selected_vibe' => null,
        ];
        if (Schema::hasTable('experience_user_preference_status')) {
            $totalUsers = DB::table('users')->count();
            $completed = DB::table('experience_user_preference_status')->where('is_completed', true)->count();
            $profileCompletion['total_users'] = $totalUsers;
            $profileCompletion['completed_count'] = $completed;
            $profileCompletion['completion_rate'] = $totalUsers > 0 ? round(($completed / $totalUsers) * 100, 2) : 0.0;
        }
        if (
            Schema::hasTable('experience_preference_questions') &&
            Schema::hasTable('experience_preference_options') &&
            Schema::hasTable('experience_user_preference_answers')
        ) {
            $vibeQuestionId = DB::table('experience_preference_questions')
                ->where('code', 'vibe')
                ->value('id');
            if ($vibeQuestionId) {
                $topVibe = DB::table('experience_user_preference_answers as a')
                    ->join('experience_preference_options as o', 'o.id', '=', 'a.option_id')
                    ->where('a.question_id', $vibeQuestionId)
                    ->select('o.label', DB::raw('count(*) as cnt'))
                    ->groupBy('o.label')
                    ->orderByDesc('cnt')
                    ->first();
                if ($topVibe) {
                    $profileCompletion['most_selected_vibe'] = $topVibe->label;
                }
            }
        }

        return response()->json([
            'kpis' => [
                'today_revenue' => (float) $todayRevenue,
                'today_paid_bookings' => (int) $todayPaidBookings,
                'seven_day_revenue' => (float) $sevenDayRevenue,
                'conversion_rate' => (float) $conversionRate,
                'active_experiences' => (int) $activeExperiences,
                'pending_approvals' => (int) $pendingApprovals,
            ],
            'action_required' => [
                'pending_approvals' => $pendingList,
                'high_cancellations' => $highCancellation,
                'low_ratings' => $lowRatings,
                'slots_almost_full' => $slotsAlmostFull,
            ],
            'revenue_trend' => $revenueTrend,
            'booking_funnel' => $funnel,
            'top_experiences' => $topExperiences,
            'vendor_performance' => $vendorPerformance,
            'profile_completion' => $profileCompletion,
        ]);
    }
}
