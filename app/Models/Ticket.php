<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'paquete_id',
        'lavador_id',
        'placas',
        'fecha_hora',
        'fecha_pago',
        'estado',
        'importe',
        'forma_pago',
        'monto_recibido',
        'cambio',
    ];

    // ✅ Esto convierte automáticamente a Carbon
    protected $casts = [
        'fecha_hora' => 'datetime',
        'fecha_pago' => 'datetime',
    ];

    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function paquete()
    {
        return $this->belongsTo(Paquete::class);
    }

    public function lavador()
    {
        return $this->belongsTo(Lavador::class);
    }

    // ✅ Ajuste: la tabla pivote usa servicio_id en lugar de paquete_id
    public function serviciosAdicionales()
    {
        return $this->belongsToMany(
            Paquete::class,       // Modelo relacionado
            'ticket_servicios',   // Tabla pivote
            'ticket_id',          // FK hacia tickets
            'servicio_id'         // FK hacia paquetes/servicios
        );
    }
}
