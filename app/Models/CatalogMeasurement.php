<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatalogMeasurement extends Model
{
    protected $fillable = [
        'catalog_id',
        'measurement_name',
        'measurement_label',
        'unit',
        'is_required',
        'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relasi ke katalog
    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class);
    }
}
