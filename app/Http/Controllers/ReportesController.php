<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Lavador;

class ReportesController extends Controller
{
    public function index(Request $request)
    {
        // 🔹 Filtro por fecha
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');

        $query = Ticket::with(['lavador','serviciosAdicionales'])
            ->where('estado','finalizado'); // ✅ Solo tickets finalizados

        if ($fechaInicio) {
            $query->whereDate('fecha_hora', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('fecha_hora', '<=', $fechaFin);
        }

        $tickets = $query->get();

        // 🔹 KPIs básicos
        $numeroServicios = $tickets->count();
        $ingresoTotal = $tickets->sum('importe');
        $ticketPromedio = $numeroServicios > 0 ? $ingresoTotal / $numeroServicios : 0;
        $clientesAtendidos = $tickets->pluck('cliente_id')->unique()->count();

        // 🔹 Ingreso por método de pago
        $ingresoPorMetodo = $tickets->groupBy('forma_pago')->map(function ($grupo) {
            return $grupo->sum('importe');
        });

        // 🔹 Ingreso por paquete
        $ingresoPorPaquete = $tickets->groupBy('paquete_id')->map(function ($grupo) {
            return $grupo->sum('importe');
        });

        // 🔹 Ingresos por servicios adicionales
        $ingresosServicios = 0;
        foreach ($tickets as $ticket) {
            $ingresosServicios += $ticket->serviciosAdicionales->sum('precio');
        }

        // 🔹 Métricas por lavador
        $lavadores = Lavador::where('estatus','activo')->get()->map(function($lavador) use ($tickets) {
            $ticketsLavador = $tickets->where('lavador_id',$lavador->id);
            return [
                'lavador' => $lavador->nombre,
                'paquetes' => $ticketsLavador->count(),
                'servicios' => $ticketsLavador->pluck('serviciosAdicionales')->flatten()->count(),
                'ingresos' => $ticketsLavador->sum('importe'),
            ];
        });

        // 🔹 Tiempo promedio de lavado (minutos)
        $tiempos = [];
        foreach ($tickets as $ticket) {
            if ($ticket->fecha_hora && $ticket->fecha_pago) {
                $tiempos[] = $ticket->fecha_hora->diffInMinutes($ticket->fecha_pago);
            }
        }
        $promedioLavado = count($tiempos) > 0 ? round(array_sum($tiempos)/count($tiempos),2) : 0;

        // 🔹 Productividad por lavado
        $productividad = [
            'servicios' => $numeroServicios,
            'paquetes'  => $tickets->pluck('paquete_id')->unique()->count(),
            'ingresos'  => $ingresoTotal,
        ];

        return view('reportes.index', compact(
            'numeroServicios',
            'ingresoTotal',
            'ticketPromedio',
            'ingresoPorMetodo',
            'ingresoPorPaquete',
            'clientesAtendidos',
            'fechaInicio',
            'fechaFin',
            'ingresosServicios',
            'lavadores',
            'promedioLavado',
            'productividad' // ✅ nuevo indicador
        ));
    }
}
