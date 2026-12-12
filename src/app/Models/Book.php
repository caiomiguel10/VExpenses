<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'price',
        'stock',
        'rating',
        'url',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'rating' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

        public function priceHistories(): HasMany
    {
        return $this->hasMany(BookPriceHistory::class);
    }
}
