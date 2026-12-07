<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TgsxWorkflowEntry extends Model
{
    protected $fillable = [
        'uuid', 'sheet', 'entry_date', 'content', 'unit',
        'price_thousand', 'qty_chi', 'qty_nhap', 'qty_khac',
        'carry_qty', 'carry_amount_thousand', 'amount_chi',
        'amount_nhap', 'amount_khac', 'profit',
        'status', 'sync_status', 'created_by', 'reviewed_by',
        'reviewed_at', 'rejection_reason', 'sync_error',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'reviewed_at' => 'datetime',
        'price_thousand' => 'decimal:3',
        'qty_chi' => 'decimal:3',
        'qty_nhap' => 'decimal:3',
        'qty_khac' => 'decimal:3',
        'carry_qty' => 'decimal:3',
        'carry_amount_thousand' => 'decimal:3',
        'amount_chi' => 'decimal:2',
        'amount_nhap' => 'decimal:2',
        'amount_khac' => 'decimal:2',
        'profit' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
