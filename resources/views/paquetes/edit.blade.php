@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Paquete/Servicio</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('paquetes.update', $paquete) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo *</label>
            <select name="tipo" id="tipo" class="form-select" required>
                <option value="paquete" {{ $paquete->tipo === 'paquete' ? 'selected' : '' }}>Paquete</option>
                <option value="servicio" {{ $paquete->tipo === 'servicio' ? 'selected' : '' }}>Servicio</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ $paquete->nombre }}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción *</label>
            <textarea name="descripcion" id="descripcion" class="form-control" required>{{ $paquete->descripcion }}</textarea>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio *</label>
            <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="{{ $paquete->precio }}" required>
        </div>

        <div class="mb-3">
            <label for="estatus" class="form-label">Estatus *</label>
            <select name="estatus" id="estatus" class="form-select" required>
                <option value="activo" {{ $paquete->estatus === 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ $paquete->estatus === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Actualizar</button>
        <a href="{{ route('paquetes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
