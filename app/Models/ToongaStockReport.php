<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToongaStockReport extends Model
{
    protected $fillable = [
        'generated_by',
        'generated_role',
        'start_date',
        'end_date',
        'period_label',
        'items_count',
        'total_in',
        'total_out',
        'total_remaining',
        'total_value_in',
        'total_value_out',
        'file_path',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'items_count' => 'integer',
        'total_in' => 'integer',
        'total_out' => 'integer',
        'total_remaining' => 'integer',
        'total_value_in' => 'decimal:2',
        'total_value_out' => 'decimal:2',
    ];

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
