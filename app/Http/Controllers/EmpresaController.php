<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresa = Empresa::first(); // Solo una empresa registrada
        return view('empresa.index', compact('empresa'));
    }

    public function edit()
    {
        $empresa = Empresa::first();
        return view('empresa.edit', compact('empresa'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150',
            'rfc' => 'required|string|max:20',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'correo' => 'required|email|max:100',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Buscar empresa existente o crear una nueva
        $empresa = Empresa::first();

        if (!$empresa) {
            $empresa = new Empresa();
        }

        // Si hay logo, guardarlo
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $path;
        }

        // Asignar valores y guardar
        $empresa->fill($validated);
        $empresa->save();

        return redirect()->route('empresa.index')->with('success', 'Datos de la empresa guardados correctamente.');
    }
}
