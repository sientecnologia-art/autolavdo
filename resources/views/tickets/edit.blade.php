@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Ticket #{{ $ticket->id }}</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('tickets.update', $ticket->id) }}">
        @csrf
        @method('PUT')

        <!-- Datos del vehículo -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Datos del Vehículo
            </div>
            <div class="card-body">
                <p><strong>Placas:</strong> {{ $ticket->placas }}</p>
                <p><strong>Marca:</strong> {{ $ticket->cliente->marca ?? 'N/A' }}</p>
                <p><strong>Modelo:</strong> {{ $ticket->cliente->modelo ?? 'N/A' }}</p>
            </div>
        </div>

        <!-- Datos del cliente -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                Datos del Cliente
            </div>
            <div class="card-body">
                <p><strong>Nombre:</strong> {{ $ticket->cliente->nombre ?? 'N/A' }}</p>
                <p><strong>Teléfono:</strong> {{ $ticket->cliente->telefono ?? 'N/A' }}</p>
                <p><strong>Correo:</strong> {{ $ticket->cliente->correo ?? 'N/A' }}</p>
            </div>
        </div>

        <!-- Servicio principal -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                Servicio
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="paquete_id" class="form-label">Paquete</label>
                    <select name="paquete_id" id="paquete_id" class="form-select" required>
                        @foreach($paquetes as $paquete)
                            <option value="{{ $paquete->id }}" 
                                {{ $ticket->paquete_id == $paquete->id ? 'selected' : '' }}>
                                {{ $paquete->nombre }} - ${{ $paquete->precio }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="lavador_id" class="form-label">Lavador</label>
                    <select name="lavador_id" id="lavador_id" class="form-select" required>
                        @foreach($lavadores as $lavador)
                            <option value="{{ $lavador->id }}" 
                                {{ $ticket->lavador_id == $lavador->id ? 'selected' : '' }}>
                                {{ $lavador->nombre }} {{ $lavador->apellido_paterno }} {{ $lavador->apellido_materno }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Servicios adicionales -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                Servicios Adicionales
            </div>
            <div class="card-body">
                @foreach($servicios as $servicio)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" 
                               name="servicios_adicionales[]" 
                               value="{{ $servicio->id }}"
                               id="servicio{{ $servicio->id }}"
                               {{ $ticket->serviciosAdicionales->contains($servicio->id) ? 'checked' : '' }}>
                        <label class="form-check-label" for="servicio{{ $servicio->id }}">
                            {{ $servicio->nombre }} - ${{ $servicio->precio }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Estado -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                Estado del Ticket
            </div>
            <div class="card-body">
                <select name="estado" class="form-select" required>
                    <option value="activo" {{ $ticket->estado == 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="finalizado" {{ $ticket->estado == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                    <option value="cancelado" {{ $ticket->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Ticket</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
