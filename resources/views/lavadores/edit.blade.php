@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Lavador</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ✅ Ajuste: ahora el parámetro se llama lavador -->
    <form action="{{ route('lavadores.update', $lavador->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $lavador->nombre) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellido Paterno</label>
            <input type="text" name="apellido_paterno" class="form-control" value="{{ old('apellido_paterno', $lavador->apellido_paterno) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellido Materno</label>
            <input type="text" name="apellido_materno" class="form-control" value="{{ old('apellido_materno', $lavador->apellido_materno) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Celular</label>
            <input type="text" name="celular" class="form-control" value="{{ old('celular', $lavador->celular) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo', $lavador->correo) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $lavador->direccion) }}">
        </div>

        <!-- INE Anverso -->
        <div class="mb-3">
            <label class="form-label">INE Anverso</label>
            @if($lavador->ine_anverso)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $lavador->ine_anverso) }}" alt="INE Anverso" class="img-thumbnail" width="200">
                </div>
            @endif
            <input type="file" name="ine_anverso" class="form-control" accept="image/*">
        </div>

        <!-- INE Reverso -->
        <div class="mb-3">
            <label class="form-label">INE Reverso</label>
            @if($lavador->ine_reverso)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $lavador->ine_reverso) }}" alt="INE Reverso" class="img-thumbnail" width="200">
                </div>
            @endif
            <input type="file" name="ine_reverso" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label">Estatus</label>
            <select name="estatus" class="form-select" required>
                <option value="activo" {{ $lavador->estatus === 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ $lavador->estatus === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('lavadores.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
