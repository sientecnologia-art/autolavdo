@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Perfil de la Empresa</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($empresa)
        <div class="card">
            <div class="card-body">
                <h4>{{ $empresa->nombre }}</h4>
                <p><strong>RFC:</strong> {{ $empresa->rfc }}</p>
                <p><strong>Dirección:</strong> {{ $empresa->direccion }}</p>
                <p><strong>Teléfono:</strong> {{ $empresa->telefono }}</p>
                <p><strong>Correo:</strong> {{ $empresa->correo }}</p>
                @if($empresa->logo)
                    <img src="{{ asset('storage/'.$empresa->logo) }}" alt="Logo" height="80">
                @endif
                <a href="{{ route('empresa.edit') }}" class="btn btn-primary mt-3">Editar</a>
            </div>
        </div>
    @else
        <p>No hay datos de empresa registrados.</p>
        <a href="{{ route('empresa.edit') }}" class="btn btn-primary">Registrar Empresa</a>
    @endif
</div>
@endsection
