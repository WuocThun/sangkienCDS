<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
   protected $fillable = [
    'title',
    'slug',
    'description',
    'thumbnail',
    'duration',
    'sort_order',
    'is_active',
];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'duration' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function topics(): HasMany
    {
        return $this->hasMany(LessonTopic::class)
            ->orderBy('sort_order');
    }
}
