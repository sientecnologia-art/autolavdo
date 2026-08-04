@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Detalle del Ticket #{{ $ticket->id }}</h1>

    <!-- Información principal del ticket -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Información del Ticket
        </div>
        <div class="card-body">
            <p><strong>Placas:</strong> {{ $ticket->placas }}</p>
            <p><strong>Cliente:</strong> {{ $ticket->cliente->nombre ?? 'N/A' }}</p>
            <p><strong>Teléfono:</strong> {{ $ticket->cliente->telefono ?? 'N/A' }}</p>
            <p><strong>Correo:</strong> {{ $ticket->cliente->correo ?? 'N/A' }}</p>
            <p><strong>Vehículo:</strong> {{ $ticket->cliente->marca ?? 'N/A' }} {{ $ticket->cliente->modelo ?? '' }}</p>
            <p><strong>Paquete:</strong> {{ $ticket->paquete->nombre }} - ${{ $ticket->paquete->precio }}</p>
            <p><strong>Lavador:</strong> {{ $ticket->lavador->nombre ?? 'N/A' }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($ticket->estado) }}</p>
            <p><strong>Importe total:</strong> ${{ $ticket->importe }}</p>
            <p><strong>Fecha de registro:</strong> {{ $ticket->fecha_hora }}</p>
            @if($ticket->fecha_pago)
                <p><strong>Fecha de pago:</strong> {{ $ticket->fecha_pago }}</p>
                <p><strong>Forma de pago:</strong> {{ $ticket->forma_pago }}</p>
            @endif
        </div>
    </div>

    <!-- Servicios adicionales -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            Servicios Adicionales
        </div>
        <div class="card-body">
            @if($ticket->serviciosAdicionales->count() > 0)
                <ul>
                    @foreach($ticket->serviciosAdicionales as $servicio)
                        <li>{{ $servicio->nombre }} - ${{ $servicio->precio }}</li>
                    @endforeach
                </ul>
            @else
                <p>No se agregaron servicios adicionales.</p>
            @endif
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="d-flex gap-2">
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Volver al listado</a>
        @if(Auth::user()->rol === 'administrador')
            <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-warning">Editar</a>
            <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este ticket?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </form>
        @endif
    </div>
</div>
@endsection
