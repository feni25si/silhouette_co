<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Review;

class Catalog extends Model
{
    protected $fillable = [
        // Informasi produk
        'name',
        'category',
        'description',
        'price',
        'image',
        'service_type',

        // Informasi tambahan
        'material',
        'production_time',

        // Informasi promo
        'discount_price',
        'promo_start',
        'promo_end',
        'is_promo',

        // Status katalog
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'promo_start' => 'date',
        'promo_end' => 'date',
        'is_promo' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relasi warna katalog
    public function colors(): HasMany
    {
        return $this->hasMany(CatalogColor::class);
    }

    // Relasi size chart katalog
    public function sizeCharts(): HasMany
    {
        return $this->hasMany(CatalogSizeChart::class);
    }

    // Relasi kebutuhan ukuran custom
    public function measurements(): HasMany
    {
        return $this->hasMany(CatalogMeasurement::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
