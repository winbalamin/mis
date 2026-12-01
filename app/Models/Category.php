<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use Translatable;

    protected $fillable = [
        'provider',
        'name',
        'name_my',
        'slug',
        'summary',
        'summary_my',
        'sort_order',
    ];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('name');
    }
}
