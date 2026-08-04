@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Detalle del Cliente</h1>

    <div class="card">
        <div class="card-body">
            <h5>Cliente #{{ $cliente->id }}</h5>
            <p><strong>Nombre:</strong> {{ $cliente->nombre }}</p>
            <p><strong>Placas:</strong> {{ $cliente->placas }}</p>
            <p><strong>Marca:</strong> {{ $cliente->marca }}</p>
            <p><strong>Modelo:</strong> {{ $cliente->modelo }}</p>
            <p><strong>Teléfono:</strong> {{ $cliente->telefono ?? 'No registrado' }}</p>
            <p><strong>Correo:</strong> {{ $cliente->correo ?? 'No registrado' }}</p>

        </div>
    </div>

    <a href="{{ route('clientes.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection
