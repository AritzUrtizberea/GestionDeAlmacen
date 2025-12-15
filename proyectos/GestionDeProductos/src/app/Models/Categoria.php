<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
    ];
    
    /**
     * Define la relación 1:N (Una Categoría TIENE MUCHOS Productos).
     */
    public function productos()
    {
        // El nombre del método va en plural
        return $this->hasMany(Producto::class, 'category_id');
    }
}

