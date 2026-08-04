@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Reportes</h1>

    <!-- Filtro por fecha -->
    <form method="GET" action="{{ route('reportes.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label for="fecha_inicio" class="form-label">Fecha inicio</label>
            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
        </div>
        <div class="col-md-4">
            <label for="fecha_fin" class="form-label">Fecha fin</label>
            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
    </form>

    <!-- KPIs -->
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center mb-3">
                <div class="card-header">Número de Servicios</div>
                <div class="card-body">
                    <h3>{{ $numeroServicios }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center mb-3">
                <div class="card-header">Ingreso Total</div>
                <div class="card-body">
                    <h3>${{ number_format($ingresoTotal,2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center mb-3">
                <div class="card-header">Ticket Promedio</div>
                <div class="card-body">
                    <h3>${{ number_format($ticketPromedio,2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Ingreso por método de pago -->
    <div class="card mb-3">
        <div class="card-header">Ingresos por Método de Pago</div>
        <div class="card-body">
            <ul>
                @foreach($ingresoPorMetodo as $metodo => $total)
                    <li>{{ ucfirst($metodo) }}: ${{ number_format($total,2) }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Ingresos por paquete -->
    <div class="card mb-3">
        <div class="card-header">Ingresos por Paquete</div>
        <div class="card-body">
            <ul>
                @foreach($ingresoPorPaquete as $paquete => $total)
                    <li>Paquete #{{ $paquete }}: ${{ number_format($total,2) }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Ingresos por servicios adicionales -->
    <div class="card mb-3">
        <div class="card-header">Ingresos por Servicios Adicionales</div>
        <div class="card-body">
            <h4>${{ number_format($ingresosServicios,2) }}</h4>
        </div>
    </div>

    <!-- Métricas por lavador -->
    <div class="card mb-3">
        <div class="card-header">Productividad por Lavador</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Lavador</th>
                        <th>Paquetes</th>
                        <th>Servicios Adicionales</th>
                        <th>Ingresos</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lavadores as $lavador)
                        <tr>
                            <td>{{ $lavador['lavador'] }}</td>
                            <td>{{ $lavador['paquetes'] }}</td>
                            <td>{{ $lavador['servicios'] }}</td>
                            <td>${{ number_format($lavador['ingresos'],2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tiempo promedio de lavado -->
    <div class="card mb-3">
        <div class="card-header">Tiempo Promedio de Lavado</div>
        <div class="card-body">
            <h4>{{ $promedioLavado }} minutos</h4>
        </div>
    </div>

    <!-- Productividad general -->
    <div class="card mb-3">
        <div class="card-header bg-dark text-white">Productividad General</div>
        <div class="card-body">
            <p><strong>Número de Servicios:</strong> {{ $productividad['servicios'] }}</p>
            <p><strong>Número de Paquetes:</strong> {{ $productividad['paquetes'] }}</p>
            <p><strong>Ingresos Generados:</strong> ${{ number_format($productividad['ingresos'],2) }}</p>
        </div>
    </div>
</div>
@endsection
