<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatalogSizeChart extends Model
{
    protected $fillable = [
        'catalog_id',
        'size_label',
        'measurements',
    ];

    protected $casts = [
        'measurements' => 'array',
    ];

    // Relasi ke katalog
    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class);
    }
}
