<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cliente;

class ClienteController extends Controller
{
    /**
     * Mostrar listado de clientes con paginación y búsqueda.
     */
    public function index(Request $request)
    {
        $query = Cliente::query();

        // 🔹 Filtro por nombre o placas
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('placas', 'like', "%{$search}%");
            });
        }

        $clientes = $query->paginate(10);

        return view('clientes.index', compact('clientes'));
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            return view('clientes.create');
        }

        return redirect('/dashboard')->with('error', 'No tienes permisos para crear clientes.');
    }

    /**
     * Guardar nuevo cliente.
     */
    public function store(Request $request)
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            
            // 🔹 Validación
            $validated = $request->validate([
                'placas' => 'required|string|max:20',
                'marca'  => 'required|string|max:50',
                'modelo' => 'required|string|max:50',
                'nombre' => 'nullable|string|max:100',
                'telefono' => 'nullable|string|max:20',
                'correo' => 'nullable|email|max:100',
            ]);

            // 🔹 Convertir a mayúsculas los campos clave
            $validated['placas'] = strtoupper($validated['placas']);
            $validated['marca']  = strtoupper($validated['marca']);
            $validated['modelo'] = strtoupper($validated['modelo']);
            if (!empty($validated['nombre'])) {
                $validated['nombre'] = strtoupper($validated['nombre']);
            }

            $cliente = new Cliente($validated);
            $cliente->save();

            return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
        }

        return redirect('/dashboard')->with('error', 'No tienes permisos para registrar clientes.');
    }

    /**
     * Mostrar cliente específico.
     */
    public function show(Cliente $cliente)
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            return view('clientes.show', compact('cliente'));
        }

        return redirect('/dashboard')->with('error', 'No tienes permisos para ver detalles de clientes.');
    }

    /**
     * Editar cliente.
     */
    public function edit(Cliente $cliente)
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            return view('clientes.edit', compact('cliente'));
        }

        return redirect('/dashboard')->with('error', 'No tienes permisos para editar clientes.');
    }

    /**
     * Actualizar cliente.
     */
    public function update(Request $request, Cliente $cliente)
    {
        if (Auth::user()->rol === 'administrador' || Auth::user()->rol === 'cajero') {
            
            // 🔹 Validación
            $validated = $request->validate([
                'placas' => 'required|string|max:20',
                'marca'  => 'required|string|max:50',
                'modelo' => 'required|string|max:50',
                'nombre' => 'nullable|string|max:100',
                'telefono' => 'nullable|string|max:20',
                'correo' => 'nullable|email|max:100',
            ]);

            // 🔹 Convertir a mayúsculas los campos clave
            $validated['placas'] = strtoupper($validated['placas']);
            $validated['marca']  = strtoupper($validated['marca']);
            $validated['modelo'] = strtoupper($validated['modelo']);
            if (!empty($validated['nombre'])) {
                $validated['nombre'] = strtoupper($validated['nombre']);
            }

            $cliente->update($validated);

            return redirect()->route('clientes.index')->with('success', 'Cliente actualizado correctamente.');
        }

        return redirect('/dashboard')->with('error', 'No tienes permisos para actualizar clientes.');
    }

    /**
     * Eliminar cliente.
     */
    public function destroy(Cliente $cliente)
    {
        if (Auth::user()->rol === 'administrador') {
            $cliente->delete();
            return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
        }

        return redirect('/dashboard')->with('error', 'No tienes permisos para eliminar clientes.');
    }
}
