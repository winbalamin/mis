<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    use Translatable;

    protected $fillable = [
        'category_id',
        'provider',
        'name',
        'name_my',
        'slug',
        'standard_code',
        'summary',
        'summary_my',
        'is_featured',
        'sort_order',
        'price_amount',
        'price_currency',
        'lessons',
        'duration_hours',
        'source_url',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'price_amount' => 'decimal:2',
            'duration_hours' => 'decimal:1',
        ];
    }

    public function priceLabel(): ?string
    {
        return null;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
