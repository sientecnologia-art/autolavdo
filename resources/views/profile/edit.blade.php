@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Perfil</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="#">
        @csrf
        <!-- Aquí puedes conectar con tu UserController si decides guardar cambios -->

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="{{ Auth::user()->name }}" readonly>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="{{ Auth::user()->email }}" readonly>
        </div>

        <!-- Si quieres permitir edición, quita readonly y conecta con tu controlador -->
        <button type="submit" class="btn btn-success" disabled>Guardar Cambios</button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Regresar</a>
    </form>
</div>
@endsection
