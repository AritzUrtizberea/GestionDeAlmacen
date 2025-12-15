<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'name',
        'price',
        'stock',
    ];

    /**
     * Define la relación N:1 (Un Producto PERTENECE A una Categoría).
     */
    public function category() // <-- 2. Añade este método
    {
        // El nombre del método va en singular
        return $this->belongsTo(Categoria::class, 'category_id');
    }

public function proveedores(): BelongsToMany // <-- AÑADIR ': BelongsToMany' y el 'use' arriba
    {
        return $this->belongsToMany(Proveedor::class, 'producto_proveedor', 'producto_id', 'proveedor_id');
    }
}
