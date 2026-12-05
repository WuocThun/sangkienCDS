<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TgsxSheetSync extends Model
{
    protected $fillable = [
        'tgsx_entry_id',
        'sheet_name',
        'row_number',
        'last_synced_at',
        'last_synced_hash',
    ];

    protected function casts(): array
    {
        return [
            'last_synced_at' => 'datetime',
        ];
    }

    public function entry(): BelongsTo
    {
        return $this->belongsTo(TgsxEntry::class, 'tgsx_entry_id');
    }
}