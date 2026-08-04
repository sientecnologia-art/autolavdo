@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Registrar Cliente</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Ups!</strong> Hubo algunos problemas con los datos ingresados.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf

        <!-- Nombre completo -->
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre completo *</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>

        <!-- Placas -->
        <div class="mb-3">
            <label for="placas" class="form-label">Placas *</label>
            <input type="text" name="placas" class="form-control" value="{{ old('placas') }}" required>
        </div>

        <!-- Marca -->
        <div class="mb-3">
            <label for="marca" class="form-label">Marca *</label>
            <input type="text" name="marca" class="form-control" value="{{ old('marca') }}" required>
        </div>

        <!-- Modelo -->
        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo *</label>
            <input type="text" name="modelo" class="form-control" value="{{ old('modelo') }}" required>
        </div>

        <!-- Teléfono (opcional) -->
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono (opcional)</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
        </div>

        <!-- Correo (opcional) -->
        <div class="mb-3">
            <label for="correo" class="form-label">Correo (opcional)</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo') }}">
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
