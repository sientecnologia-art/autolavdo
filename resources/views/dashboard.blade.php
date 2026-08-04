@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Panel Principal</h1>

    <!-- 🔹 Mensajes -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- 🔹 Contenido principal -->
    <div class="row">
        <!-- Clientes -->
        <div class="col-md-6">
            <div class="card mb-3 shadow-sm">
                <div class="card-header d-flex align-items-center bg-light text-dark">
                    <img src="{{ asset('images/icons/clientes.png') }}" alt="Clientes" width="28" height="28" class="me-2">
                    Gestión de Clientes
                </div>
                <div class="card-body">
                    <p>Accede al listado y registro de clientes.</p>
                    <a href="{{ route('clientes.index') }}" class="btn btn-primary">Ver Clientes</a>
                </div>
            </div>
        </div>

        <!-- Tickets -->
        <div class="col-md-6">
            <div class="card mb-3 shadow-sm">
                <div class="card-header d-flex align-items-center bg-light text-dark">
                    <img src="{{ asset('images/icons/tickets.png') }}" alt="Tickets" width="28" height="28" class="me-2">
                    Gestión de Tickets
                </div>
                <div class="card-body">
                    <p>Accede al listado y registro de tickets.</p>
                    <a href="{{ route('tickets.index') }}" class="btn btn-primary">Ver Tickets</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔹 Sección Paquetes y Lavadores (solo administradores) -->
    @if(Auth::check() && Auth::user()->rol === 'administrador')
        <div class="row mt-4">
            <!-- Paquetes y Servicios -->
            <div class="col-md-6">
                <div class="card mb-3 shadow-sm">
                    <div class="card-header d-flex align-items-center bg-light text-dark">
                        <img src="{{ asset('images/icons/paquetes.png') }}" alt="Paquetes" width="28" height="28" class="me-2">
                        Gestión de Paquetes y Servicios
                    </div>
                    <div class="card-body">
                        <p>Administra los paquetes y servicios adicionales: alta, baja, modificación e inactivación.</p>
                        <a href="{{ route('paquetes.index') }}" class="btn btn-primary">Ver Paquetes/Servicios</a>
                    </div>
                </div>
            </div>

            <!-- Lavadores -->
            <div class="col-md-6">
                <div class="card mb-3 shadow-sm">
                    <div class="card-header d-flex align-items-center bg-light text-dark">
                        <img src="{{ asset('images/icons/lavadores.png') }}" alt="Lavadores" width="28" height="28" class="me-2">
                        Gestión de Lavadores
                    </div>
                    <div class="card-body">
                        <p>Administra el registro de lavadores: alta, baja y modificación.</p>
                        <a href="{{ route('lavadores.index') }}" class="btn btn-primary">Ver Lavadores</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 🔹 Sección Reportes y Configuración del Sistema -->
        <div class="row mt-4">
            <!-- Reportes -->
            <div class="col-md-6">
                <div class="card mb-3 shadow-sm">
                    <div class="card-header d-flex align-items-center bg-light text-dark">
                        <img src="{{ asset('images/icons/reportes.png') }}" alt="Reportes" width="28" height="28" class="me-2">
                        Reportes
                    </div>
                    <div class="card-body">
                        <p>Accede a los reportes con KPIs y filtros por fecha.</p>
                        <a href="{{ route('reportes.index') }}" class="btn btn-primary">Ver Reportes</a>
                    </div>
                </div>
            </div>

            <!-- Configuración del Sistema -->
            <div class="col-md-6">
                <div class="card mb-3 shadow-sm">
                    <div class="card-header d-flex align-items-center bg-light text-dark">
                        <img src="{{ asset('images/icons/configuracion.png') }}" alt="Configuración" width="28" height="28" class="me-2">
                        Configuración del Sistema
                    </div>
                    <div class="card-body">
                        <p>Administra los datos de la empresa y la programación de respaldos automáticos.</p>
                        <a href="{{ route('empresa.index') }}" class="btn btn-primary me-2">Datos Empresa</a>
                        <a href="{{ route('backups.index') }}" class="btn btn-primary">Programar Respaldo</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
