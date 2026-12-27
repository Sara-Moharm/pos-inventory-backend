<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subcategory extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'is_active',
    ];

    // Cast is_active to a boolean when retrieving it from the database.
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // A subcategory belongs to one main category.
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // A subcategory can contain multiple products.
    // public function products(): HasMany
    // {
    //     return $this->hasMany(Product::class);
    // }
}
