@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Pago del Ticket #{{ $ticket->id }}</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Información del ticket -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Información del Ticket
        </div>
        <div class="card-body">
            <p><strong>Cliente:</strong> {{ $ticket->cliente->nombre ?? 'N/A' }}</p>
            <p><strong>Placas:</strong> {{ $ticket->placas }}</p>
            <p><strong>Paquete:</strong> {{ $ticket->paquete->nombre }} - ${{ number_format($ticket->paquete->precio,2) }}</p>
            <p><strong>Lavador:</strong> {{ $ticket->lavador->nombre ?? 'N/A' }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($ticket->estado) }}</p>
        </div>
    </div>

    <!-- Servicios adicionales -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            Servicios Adicionales
        </div>
        <div class="card-body">
            @if($ticket->serviciosAdicionales->count() > 0)
                <ul>
                    @foreach($ticket->serviciosAdicionales as $servicio)
                        <li>{{ $servicio->nombre }} - ${{ number_format($servicio->precio,2) }}</li>
                    @endforeach
                </ul>
            @else
                <p>No se agregaron servicios adicionales.</p>
            @endif
        </div>
    </div>

    <!-- Monto total -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            Monto Total
        </div>
        <div class="card-body">
            <h4>$ {{ number_format($ticket->importe,2) }}</h4>
        </div>
    </div>

    <!-- Formulario de pago -->
    <form action="{{ route('tickets.finalizar', $ticket->id) }}" method="POST" id="formPago">
        @csrf

        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                Forma de Pago
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <select name="forma_pago" id="forma_pago" class="form-select" required>
                        <option value="">Seleccione una forma de pago</option>
                        <option value="efectivo">Efectivo</option>
                        <option value="tarjeta">Tarjeta</option>
                        <option value="transferencia">Transferencia</option>
                    </select>
                </div>

                <!-- Campo para monto recibido (solo efectivo) -->
                <div class="mb-3" id="montoRecibidoGroup" style="display:none;">
                    <label for="monto_recibido" class="form-label">Monto recibido (solo efectivo)</label>
                    <input type="number" step="0.01" name="monto_recibido" id="monto_recibido" class="form-control">
                    <small id="mensajeCambio" class="text-success"></small>
                    <small id="mensajeError" class="text-danger"></small>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Finalizar Ticket</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const formaPago = document.getElementById('forma_pago');
    const montoRecibidoGroup = document.getElementById('montoRecibidoGroup');
    const montoRecibidoInput = document.getElementById('monto_recibido');
    const mensajeCambio = document.getElementById('mensajeCambio');
    const mensajeError = document.getElementById('mensajeError');
    const formPago = document.getElementById('formPago');
    const total = {{ $ticket->importe }};

    formaPago.addEventListener('change', function() {
        if (this.value === 'efectivo') {
            montoRecibidoGroup.style.display = 'block';
        } else {
            montoRecibidoGroup.style.display = 'none';
            mensajeCambio.textContent = '';
            mensajeError.textContent = '';
        }
    });

    montoRecibidoInput.addEventListener('input', function() {
        const recibido = parseFloat(this.value);
        if (!isNaN(recibido)) {
            if (recibido < total) {
                mensajeError.textContent = 'El monto ingresado es menor al total a pagar.';
                mensajeCambio.textContent = '';
            } else {
                const cambio = recibido - total;
                mensajeCambio.textContent = 'Cambio: $' + cambio.toFixed(2);
                mensajeError.textContent = '';
            }
        } else {
            mensajeCambio.textContent = '';
            mensajeError.textContent = '';
        }
    });

    formPago.addEventListener('submit', function(e) {
        if (formaPago.value === 'efectivo') {
            const recibido = parseFloat(montoRecibidoInput.value);
            if (isNaN(recibido) || recibido < total) {
                e.preventDefault();
                mensajeError.textContent = 'El monto ingresado es menor al total a pagar. No se puede guardar.';
            }
        }
    });
});
</script>
@endsection
