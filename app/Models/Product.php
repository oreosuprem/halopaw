<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'stock',
        'weight_grams',
        'target_species',
        'dosage_info',
        'requires_prescription',
        'expired_at',
        'image',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'requires_prescription' => 'boolean',
            'expired_at' => 'date',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return Review::where('reviewable_type', 'product')
            ->where('reviewable_id', $this->id)
            ->with('user')
            ->latest();
    }
}
