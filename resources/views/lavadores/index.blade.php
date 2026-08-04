@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Gestión de Lavadores</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- 🔹 Buscador -->
    <form method="GET" action="{{ route('lavadores.index') }}" class="mb-3 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Buscar por nombre o apellido" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Buscar</button>
    </form>

    <a href="{{ route('lavadores.create') }}" class="btn btn-success mb-3">Nuevo Lavador</a>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Celular</th>
                <th>Correo</th>
                <th>Estatus</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lavadores as $lavador)
                <tr>
                    <td>{{ $lavador->id }}</td>
                    <td>{{ $lavador->nombre }}</td>
                    <td>{{ $lavador->apellido_paterno }}</td>
                    <td>{{ $lavador->apellido_materno }}</td>
                    <td>{{ $lavador->celular }}</td>
                    <td>{{ $lavador->correo }}</td>
                    <td>
                        <span class="badge {{ $lavador->estatus === 'activo' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($lavador->estatus) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('lavadores.edit', $lavador) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('lavadores.destroy', $lavador) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Inactivar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- 🔹 Paginación -->
    {{ $lavadores->links('pagination::bootstrap-5') }}
</div>
@endsection
