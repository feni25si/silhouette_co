<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'catalog_id',
        'product_name',
        'catalog_color_id',
        'color_name',
        'catalog_size_chart_id',
        'size_label',
        'size_type',
        'custom_measurements',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'custom_measurements' => 'array',
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class);
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(
            CatalogColor::class,
            'catalog_color_id'
        );
    }

    public function sizeChart(): BelongsTo
    {
        return $this->belongsTo(
            CatalogSizeChart::class,
            'catalog_size_chart_id'
        );
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}