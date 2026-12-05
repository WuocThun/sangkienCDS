<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class TgsxEntry extends Model
{
    protected static function booted(): void
{
    static::creating(function ($entry) {
        if (empty($entry->uuid)) {
            $entry->uuid = (string) Str::uuid();
        }
    });

    static::deleting(function ($entry) {
        // Bản ghi đồng bộ được xử lý riêng,
        // không tự xóa dòng Google Sheets ở đây.
    });
}
}
