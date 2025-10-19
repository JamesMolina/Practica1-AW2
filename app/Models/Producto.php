<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    /** @use HasFactory<\Database\Factories\Api\ProductoFactory> */
    use HasFactory;
    /**
     * Ensure Laravel can locate the factory in the Api namespace.
     */
    protected static function newFactory()
    {
        return \Database\Factories\Api\ProductoFactory::new();
    }
    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'precio',
        'stock',
        'categoria_id',
        'sku',
        'activo',
    ];

    public function categoria():BelongsTo
    {
        return $this->belongsTo(Categoria::class,'categoria_id');
    }
}
