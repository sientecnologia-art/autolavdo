<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lavador extends Model
{
    use HasFactory;

    protected $table = 'lavadores';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'celular',
        'correo',
        'estatus',
        'direccion',
        'ine_anverso',
        'ine_reverso',
    ];

    // 🔹 Usar id como clave de ruta
    public function getRouteKeyName()
    {
        return 'id';
    }
}
