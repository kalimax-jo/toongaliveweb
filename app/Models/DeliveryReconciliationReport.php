<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryReconciliationReport extends Model
{
    protected $fillable = [
        'generated_by',
        'generated_role',
        'start_date',
        'end_date',
        'period_label',
        'deliveries_count',
        'bonus_total',
        'pay_total',
        'total_earned',
        'file_path',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'deliveries_count' => 'integer',
        'bonus_total' => 'decimal:2',
        'pay_total' => 'decimal:2',
        'total_earned' => 'decimal:2',
    ];

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
