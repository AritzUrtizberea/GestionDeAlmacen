<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // <-- AÑADIR

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores'; // <-- MUY IMPORTANTE

    protected $fillable = ['nombre', 'email'];

    public function productos(): BelongsToMany // <-- AÑADIR ': BelongsToMany' y el 'use' arriba
    {
        return $this->belongsToMany(Producto::class, 'producto_proveedor', 'proveedor_id', 'producto_id');
        // 'producto_proveedor' es el nombre de la tabla pivote
        // 'proveedor_id' es la clave foránea del proveedor en la pivote
        // 'producto_id' es la clave foránea del producto en la pivote
    }
}