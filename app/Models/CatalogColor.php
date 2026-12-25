<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatalogColor extends Model
{
    protected $fillable = [
        'catalog_id',
        'color_name',
        'color_code',
    ];

    // Relasi ke katalog
    public function catalog(): BelongsTo
    {
        return $this->belongsTo(Catalog::class);
    }
}
