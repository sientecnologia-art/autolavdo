@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Gestión de Tickets</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">Nuevo Ticket</a>

        <!-- 🔹 Buscador por Folio -->
        <form action="{{ route('tickets.index') }}" method="GET" class="d-flex" style="max-width:300px;">
            <input type="number" name="folio" class="form-control me-2" placeholder="Buscar folio..." value="{{ request('folio') }}">
            <button type="submit" class="btn btn-outline-secondary">Buscar</button>
        </form>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Folio</th>
                <th>Placas</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Paquete</th>
                <th>Lavador</th>
                <th>Fecha/Hora Ingreso</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets->where('estado','activo') as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ $ticket->placas }}</td>
                    <td>{{ optional($ticket->cliente)->marca }}</td>
                    <td>{{ optional($ticket->cliente)->modelo }}</td>
                    <td>{{ optional($ticket->paquete)->descripcion }}</td>
                    <td>
                        {{ optional($ticket->lavador)->nombre }}
                        {{ optional($ticket->lavador)->apellido_paterno }}
                        {{ optional($ticket->lavador)->apellido_materno }}
                    </td>
                    <td>
                        {{ $ticket->fecha_hora ? \Carbon\Carbon::parse($ticket->fecha_hora)->format('d/m/Y H:i') : '' }}
                    </td>
                    <td>
                        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-info btn-sm">Ver</a>
                        
                        @php
                            $rol = strtolower(Auth::user()->rol);
                        @endphp

                        @if($rol === 'administrador')
                            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        @endif

                        @if($rol === 'administrador' || $rol === 'cajero')
                            <a href="{{ route('tickets.pago', $ticket) }}" class="btn btn-success btn-sm">Pago</a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="d-flex justify-content-center mt-3">
        {{ $tickets->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
