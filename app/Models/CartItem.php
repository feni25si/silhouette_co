<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'catalog_id',
        'catalog_color_id',
        'catalog_size_chart_id',
        'custom_measurements',
        'quantity',
        'price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'custom_measurements' => 'array',
    ];

    // Item dimiliki oleh satu keranjang
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    // Item terhubung dengan produk katalog
    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class);
    }

    // Pilihan warna produk
    public function color(): BelongsTo
    {
        return $this->belongsTo(CatalogColor::class, 'catalog_color_id');
    }

    // Pilihan ukuran produk
    public function sizeChart(): BelongsTo
    {
        return $this->belongsTo(CatalogSizeChart::class, 'catalog_size_chart_id');
    }
}

