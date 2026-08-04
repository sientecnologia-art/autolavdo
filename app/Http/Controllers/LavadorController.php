<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lavador;

class LavadorController extends Controller
{
    // 🔹 Listado con búsqueda y paginación
    public function index(Request $request)
    {
        $query = Lavador::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido_paterno', 'like', "%{$search}%")
                  ->orWhere('apellido_materno', 'like', "%{$search}%");
        }

        $lavadores = $query->paginate(10);

        return view('lavadores.index', compact('lavadores'));
    }

    // 🔹 Formulario de creación
    public function create()
    {
        return view('lavadores.create');
    }

    // 🔹 Guardar nuevo lavador
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:100',
            'apellido_materno' => 'nullable|string|max:100',
            'celular' => 'required|string|max:20',
            'correo' => 'required|email|max:150',
            'direccion' => 'nullable|string|max:255',
            'ine_anverso' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'ine_reverso' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'estatus' => 'required|in:activo,inactivo',
        ]);

        if ($request->hasFile('ine_anverso')) {
            $validated['ine_anverso'] = $request->file('ine_anverso')->store('ine', 'public');
        }

        if ($request->hasFile('ine_reverso')) {
            $validated['ine_reverso'] = $request->file('ine_reverso')->store('ine', 'public');
        }

        Lavador::create($validated);

        return redirect()->route('lavadores.index')->with('success', 'Lavador agregado correctamente.');
    }

    // 🔹 Formulario de edición
    public function edit(Lavador $lavador)
    {
        // ✅ Se pasa el modelo completo a la vista
        return view('lavadores.edit', compact('lavador'));
    }

    // 🔹 Actualizar lavador
    public function update(Request $request, Lavador $lavador)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:100',
            'apellido_materno' => 'nullable|string|max:100',
            'celular' => 'required|string|max:20',
            'correo' => 'required|email|max:150',
            'direccion' => 'nullable|string|max:255',
            'ine_anverso' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'ine_reverso' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'estatus' => 'required|in:activo,inactivo',
        ]);

        if ($request->hasFile('ine_anverso')) {
            $validated['ine_anverso'] = $request->file('ine_anverso')->store('ine', 'public');
        }

        if ($request->hasFile('ine_reverso')) {
            $validated['ine_reverso'] = $request->file('ine_reverso')->store('ine', 'public');
        }

        // ✅ Se actualiza el modelo con los datos validados
        $lavador->update($validated);

        return redirect()->route('lavadores.index')->with('success', 'Datos actualizados correctamente.');
    }

    // 🔹 "Eliminar" → cambiar estatus a inactivo
    public function destroy(Lavador $lavador)
    {
        $lavador->update(['estatus' => 'inactivo']);
        return redirect()->route('lavadores.index')->with('success', 'Lavador marcado como inactivo.');
    }
}
