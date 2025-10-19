<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Categoria extends Model
{
    
    /** @use HasFactory<\Database\Factories\Api\CategoriaFactory> */
    use HasFactory;
    /**
     * Ensure Laravel can locate the factory in the Api namespace.
     */
    protected static function newFactory()
    {
        return \Database\Factories\Api\CategoriaFactory::new();
    }
    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];
    public function productos():HasMany
    {
        return $this->hasMany(Producto::class,'categoria_id');
    }
}
