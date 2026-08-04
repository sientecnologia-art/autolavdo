@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Detalle del Lavador</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Lavador #:</strong> {{ $lavador->id }}</p>
            <p><strong>Nombre:</strong> {{ $lavador->nombre }}</p>
            <p><strong>Apellido Paterno:</strong> {{ $lavador->apellido_paterno }}</p>
            <p><strong>Apellido Materno:</strong> {{ $lavador->apellido_materno }}</p>
            <p><strong>Celular:</strong> {{ $lavador->celular }}</p>
            <p><strong>Correo:</strong> {{ $lavador->correo }}</p>
            <p><strong>Dirección:</strong> {{ $lavador->direccion }}</p>

            <p><strong>INE Anverso:</strong><br>
                @if($lavador->ine_anverso)
                    <img src="{{ asset('storage/'.$lavador->ine_anverso) }}" alt="INE Anverso" class="img-fluid" style="max-width:300px;">
                @else
                    <span>No disponible</span>
                @endif
            </p>

            <p><strong>INE Reverso:</strong><br>
                @if($lavador->ine_reverso)
                    <img src="{{ asset('storage/'.$lavador->ine_reverso) }}" alt="INE Reverso" class="img-fluid" style="max-width:300px;">
                @else
                    <span>No disponible</span>
                @endif
            </p>
        </div>
    </div>

    <a href="{{ route('lavadores.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection
