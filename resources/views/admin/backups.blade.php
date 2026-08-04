@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Configurar Respaldo Automático</h1>

    <!-- 🔹 Mensajes de éxito -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- 🔹 Mensajes de error -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 🔹 Formulario de configuración -->
    <div class="card border-danger">
        <div class="card-header bg-danger text-white">Respaldo Automático</div>
        <div class="card-body">
            <form action="{{ route('backups.configure') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="path" class="form-label">Ruta del respaldo</label>
                    <input type="text" id="path" name="path" class="form-control"
                           value="{{ $config->path ?? '' }}" required>
                </div>

                <div class="mb-3">
                    <label for="frequency" class="form-label">Frecuencia</label>
                    <select id="frequency" name="frequency" class="form-select">
                        <option value="daily" {{ ($config->frequency ?? '') === 'daily' ? 'selected' : '' }}>Diario</option>
                        <option value="weekly" {{ ($config->frequency ?? '') === 'weekly' ? 'selected' : '' }}>Semanal</option>
                        <option value="monthly" {{ ($config->frequency ?? '') === 'monthly' ? 'selected' : '' }}>Mensual</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="time" class="form-label">Horario</label>
                    <input type="time" id="time" name="time" class="form-control"
                           value="{{ $config->time ?? '' }}" required>
                </div>

                <button type="submit" class="btn btn-danger">Guardar configuración</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Volver al Panel</a>
            </form>
        </div>
    </div>
</div>
@endsection
