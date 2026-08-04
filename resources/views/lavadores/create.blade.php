@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Nuevo Lavador</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('lavadores.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellido Paterno</label>
            <input type="text" name="apellido_paterno" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellido Materno</label>
            <input type="text" name="apellido_materno" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Celular</label>
            <input type="text" name="celular" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">INE Anverso</label>
            <input type="file" name="ine_anverso" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">INE Reverso</label>
            <input type="file" name="ine_reverso" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Estatus</label>
            <select name="estatus" class="form-select" required>
                <option value="activo" selected>Activo</option>
                <option value="inactivo">Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('lavadores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
