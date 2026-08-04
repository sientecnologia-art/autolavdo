@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Gestión de Paquetes y Servicios</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('paquetes.create') }}" class="btn btn-primary mb-3">Nuevo Paquete/Servicio</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Tipo</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Estatus</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paquetes as $paquete)
                <tr>
                    <td>{{ ucfirst($paquete->tipo) }}</td>
                    <td>{{ $paquete->nombre }}</td>
                    <td>{{ $paquete->descripcion }}</td>
                    <td>${{ number_format($paquete->precio,2) }}</td>
                    <td>
                        @if($paquete->estatus === 'activo')
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('paquetes.edit', $paquete) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('paquetes.destroy', $paquete) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Inactivar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $paquetes->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
