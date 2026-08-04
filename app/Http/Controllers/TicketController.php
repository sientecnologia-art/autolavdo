<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Lavador;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['cliente','paquete','lavador','serviciosAdicionales']);
        if ($request->filled('folio')) {
            $query->where('id', $request->folio);
        }
        $tickets = $query->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            $paquetes = Paquete::where('estatus', 'activo')->where('tipo', 'paquete')->get();
            $lavadores = Lavador::where('estatus', 'activo')->get();
            $servicios = Paquete::where('estatus', 'activo')->where('tipo', 'servicio')->get();
            return view('tickets.create', compact('paquetes','lavadores','servicios'));
        }
        return redirect('/dashboard')->with('error', 'No tienes permisos para crear tickets.');
    }

    public function store(Request $request)
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            $validated = $request->validate([
                'placas' => 'required|string|max:20',
                'marca' => 'required|string|max:50',
                'modelo' => 'required|string|max:50',
                'paquete_id' => 'required|exists:paquetes,id',
                'lavador_id' => 'required|exists:lavadores,id',
                'telefono' => 'nullable|string|max:20',
                'correo' => 'nullable|email|max:100',
                'nombre' => 'nullable|string|max:100',
                'servicios_adicionales' => 'nullable|array',
                'servicios_adicionales.*' => 'exists:paquetes,id',
            ]);

            $cliente = Cliente::where('placas', strtoupper($validated['placas']))->first();
            if (!$cliente) {
                $cliente = Cliente::create([
                    'placas' => strtoupper($validated['placas']),
                    'marca' => strtoupper($validated['marca']),
                    'modelo' => strtoupper($validated['modelo']),
                    'telefono' => $request->telefono,
                    'correo' => $request->correo,
                    'nombre' => $request->nombre,
                ]);
            }

            $paquete = Paquete::where('id', $validated['paquete_id'])
                              ->where('estatus', 'activo')
                              ->where('tipo', 'paquete')
                              ->firstOrFail();

            $ticket = new Ticket();
            $ticket->cliente_id = $cliente->id;
            $ticket->paquete_id = $paquete->id;
            $ticket->lavador_id = $validated['lavador_id'];
            $ticket->placas = strtoupper($validated['placas']);
            $ticket->fecha_hora = now();
            $ticket->estado = 'activo';
            $ticket->importe = $paquete->precio;
            $ticket->save();

            if (!empty($validated['servicios_adicionales'])) {
                $extras = Paquete::whereIn('id', $validated['servicios_adicionales'])
                                 ->where('tipo','servicio')
                                 ->sum('precio');
                $ticket->importe += $extras;
                $ticket->save();
                $ticket->serviciosAdicionales()->attach($validated['servicios_adicionales']);
            }

            return redirect()->route('tickets.index')->with('success', 'Ticket registrado correctamente.');
        }
        return redirect('/dashboard')->with('error', 'No tienes permisos para registrar tickets.');
    }

    public function show(Ticket $ticket)
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            return view('tickets.show', compact('ticket'));
        }
        return redirect('/dashboard')->with('error', 'No tienes permisos para ver detalles de tickets.');
    }

    public function edit(Ticket $ticket)
    {
        if (Auth::user()->rol === 'administrador') {
            $paquetes = Paquete::where('estatus', 'activo')->where('tipo','paquete')->get();
            $lavadores = Lavador::where('estatus', 'activo')->get();
            $servicios = Paquete::where('estatus', 'activo')->where('tipo','servicio')->get();
            return view('tickets.edit', compact('ticket','paquetes','lavadores','servicios'));
        }
        return redirect('/dashboard')->with('error', 'No tienes permisos para editar tickets.');
    }

    public function update(Request $request, Ticket $ticket)
    {
        if (Auth::user()->rol === 'administrador') {
            $validated = $request->validate([
                'paquete_id' => 'required|exists:paquetes,id',
                'lavador_id' => 'required|exists:lavadores,id',
                'estado' => 'required|string',
                'servicios_adicionales' => 'nullable|array',
                'servicios_adicionales.*' => 'exists:paquetes,id',
            ]);

            $ticket->update([
                'paquete_id' => $validated['paquete_id'],
                'lavador_id' => $validated['lavador_id'],
                'estado' => $validated['estado'],
            ]);

            $ticket->serviciosAdicionales()->sync($validated['servicios_adicionales'] ?? []);

            $paquete = Paquete::findOrFail($validated['paquete_id']);
            $importe = $paquete->precio;
            if (!empty($validated['servicios_adicionales'])) {
                $extras = Paquete::whereIn('id', $validated['servicios_adicionales'])
                                 ->where('tipo','servicio')
                                 ->sum('precio');
                $importe += $extras;
            }
            $ticket->importe = $importe;
            $ticket->save();

            return redirect()->route('tickets.index')->with('success', 'Ticket actualizado correctamente.');
        }
        return redirect('/dashboard')->with('error', 'No tienes permisos para actualizar tickets.');
    }

    public function destroy(Ticket $ticket)
    {
        if (Auth::user()->rol === 'administrador') {
            $ticket->delete();
            return redirect()->route('tickets.index')->with('success', 'Ticket eliminado correctamente.');
        }
        return redirect('/dashboard')->with('error', 'No tienes permisos para eliminar tickets.');
    }

    public function pago(Ticket $ticket)
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            return view('tickets.pago', compact('ticket'));
        }
        return redirect('/dashboard')->with('error', 'No tienes permisos para procesar pagos.');
    }

    public function finalizar(Request $request, Ticket $ticket)
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            $request->validate([
                'forma_pago' => 'required|string',
                'monto_recibido' => 'nullable|numeric',
            ]);

            $ticket->forma_pago = $request->forma_pago;

            if ($request->forma_pago === 'efectivo') {
                if ($request->monto_recibido < $ticket->importe) {
                    return redirect()->back()->with('error', 'Monto menor al total del ticket.');
                }
                $ticket->importe = $request->monto_recibido;
            }

            $ticket->estado = 'finalizado';
            $ticket->fecha_pago = now();
            $ticket->save();

            return redirect()->route('tickets.index')->with('success', 'Ticket finalizado correctamente.');
        }
        return redirect('/dashboard')->with('error', 'No tienes permisos para finalizar tickets.');
    }

    public function buscarCliente(Request $request)
    {
        $placas = strtoupper($request->input('placas'));
        $cliente = Cliente::where('placas', $placas)->first();

        if ($cliente) {
            return response()->json([
                'success' => true,
                'cliente' => [
                    'nombre' => $cliente->nombre,
                    'marca' => $cliente->marca,
                    'modelo' => $cliente->modelo,
                    'telefono' => $cliente->telefono,
                    'correo' => $cliente->correo,
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Cliente no encontrado'
        ]);
    }
}
