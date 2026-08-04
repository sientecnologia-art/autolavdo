@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Gestión de Clientes</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('clientes.create') }}" class="btn btn-primary">Nuevo Cliente</a>

        <!-- 🔹 Buscador por nombre o placas -->
        <form action="{{ route('clientes.index') }}" method="GET" class="d-flex" style="max-width:300px;">
            <input type="text" name="search" class="form-control me-2" placeholder="Buscar cliente o placas..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-secondary">Buscar</button>
        </form>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Placas</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->id }}</td>
                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->placas }}</td>
                    <td>{{ $cliente->marca }}</td>
                    <td>{{ $cliente->modelo }}</td>
                    <td>
                        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-info btn-sm">Ver</a>
                        
                        @php
                            $rol = strtolower(Auth::user()->rol);
                        @endphp

                        @if($rol === 'administrador' || $rol === 'cajero')
                            <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning btn-sm">Editar</a>
                        @endif
                        
                        @if($rol === 'administrador')
                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No se encontraron resultados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="d-flex justify-content-center mt-3">
        {{ $clientes->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
