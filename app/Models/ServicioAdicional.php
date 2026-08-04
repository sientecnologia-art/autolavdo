<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicioAdicional extends Model
{
    use HasFactory;

    protected $table = 'servicios_adicionales';
    protected $fillable = ['nombre','precio','estatus'];

    public function tickets()
    {
        return $this->belongsToMany(Ticket::class, 'ticket_servicios', 'servicio_id', 'ticket_id');
    }
}
