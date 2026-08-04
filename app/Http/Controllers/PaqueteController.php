<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paquete;

class PaqueteController extends Controller
{
    // 🔹 Listado con paginación
    public function index()
    {
        // Usamos paginate() en lugar de all() para que funcione links()
        $paquetes = Paquete::paginate(10); // 10 registros por página
        return view('paquetes.index', compact('paquetes'));
    }

    // 🔹 Formulario de creación
    public function create()
    {
        return view('paquetes.create');
    }

    // 🔹 Guardar nuevo paquete/servicio
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:paquete,servicio',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'estatus' => 'required|in:activo,inactivo',
        ]);

        Paquete::create($validated);

        return redirect()->route('paquetes.index')->with('success', 'Paquete o servicio agregado correctamente.');
    }

    // 🔹 Formulario de edición
    public function edit(Paquete $paquete)
    {
        return view('paquetes.edit', compact('paquete'));
    }

    // 🔹 Actualizar paquete/servicio
    public function update(Request $request, Paquete $paquete)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:paquete,servicio',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'estatus' => 'required|in:activo,inactivo',
        ]);

        $paquete->update($validated);

        return redirect()->route('paquetes.index')->with('success', 'Datos actualizados correctamente.');
    }

    // 🔹 Eliminar paquete/servicio
    public function destroy(Paquete $paquete)
    {
        $paquete->delete();
        return redirect()->route('paquetes.index')->with('success', 'Registro eliminado correctamente.');
    }
}
