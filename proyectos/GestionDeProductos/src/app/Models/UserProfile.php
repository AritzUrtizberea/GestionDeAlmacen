<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserProfile extends Model
{
    use HasFactory;

    // Permitimos que estos campos se puedan guardar
    protected $fillable = ['user_id', 'telefono', 'direccion', 'ciudad', 'bio'];

    public function user()
    {
        // Un Perfil PERTENECE A (BelongsTo) un Usuario
        return $this->belongsTo(User::class);
    }
    //
}
