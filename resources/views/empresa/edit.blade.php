@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Datos de la Empresa</h1>

    <form action="{{ route('empresa.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $empresa->nombre ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">RFC</label>
            <input type="text" name="rfc" class="form-control" value="{{ old('rfc', $empresa->rfc ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $empresa->direccion ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $empresa->telefono ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo', $empresa->correo ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Logo</label>
            <input type="file" name="logo" class="form-control">
            @if($empresa && $empresa->logo)
                <img src="{{ asset('storage/'.$empresa->logo) }}" alt="Logo actual" height="80" class="mt-2">
            @endif
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection
