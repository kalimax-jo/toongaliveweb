<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackAdminNavigation
{
    public function handle(Request $request, Closure $next): Response
    {
        // Store the current admin page in session for navigation state
        if ($request->is('admin/*')) {
            $currentPage = $this->getCurrentPageName($request->path());
            session(['admin_current_page' => $currentPage]);
        }

        return $next($request);
    }

    private function getCurrentPageName($path): string
    {
        $pathMap = [
            'admin' => 'Dashboard',
            'admin/categories' => 'Category Management',
            'admin/vendors' => 'Vendor Management',
            'admin/products' => 'Product Listings',
            'admin/partners' => 'Partner Management',
            'admin/payments' => 'Payments & Commissions',
            'admin/rewards' => 'Rewards Configuration',
            'admin/analytics' => 'Analytics & Reports',
            'admin/users' => 'User Management',
            'admin/settings' => 'System Settings',
        ];

        return $pathMap[$path] ?? 'Dashboard';
    }
}