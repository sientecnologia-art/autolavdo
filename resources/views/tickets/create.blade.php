@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Nuevo Ticket</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <!-- 🔹 Sección 1: Datos del vehículo -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Datos del Vehículo
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="placas" class="form-label">Placas</label>
                    <input type="text" name="placas" id="placas" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="marca" class="form-label">Marca</label>
                    <input type="text" name="marca" id="marca" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="modelo" class="form-label">Modelo</label>
                    <input type="text" name="modelo" id="modelo" class="form-control" required>
                </div>
            </div>
        </div>

        <!-- 🔹 Sección 2: Datos del cliente -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                Datos del Cliente
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="cliente_nombre" class="form-label">Nombre</label>
                    <input type="text" name="nombre" id="cliente_nombre" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="correo" class="form-label">Correo</label>
                    <input type="email" name="correo" id="correo" class="form-control">
                </div>
            </div>
        </div>

        <!-- 🔹 Sección 3: Servicio -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                Servicio
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="paquete_id" class="form-label">Paquete</label>
                    <select name="paquete_id" id="paquete_id" class="form-select" required>
                        <option value="">Seleccione un paquete</option>
                        @foreach($paquetes as $paquete)
                            <option value="{{ $paquete->id }}">
                                {{ $paquete->nombre }} - ${{ $paquete->precio }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="lavador_id" class="form-label">Lavador</label>
                    <select name="lavador_id" id="lavador_id" class="form-select" required>
                        <option value="">Seleccione un lavador</option>
                        @foreach($lavadores as $lavador)
                            <option value="{{ $lavador->id }}">
                                {{ $lavador->nombre }} {{ $lavador->apellido_paterno }} {{ $lavador->apellido_materno }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 🔹 Sección 4: Servicios Adicionales -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                Servicios Adicionales
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#serviciosModal">
                    ¿Desea agregar servicios adicionales?
                </button>
            </div>
        </div>

        <!-- Modal de selección de servicios -->
        <div class="modal fade" id="serviciosModal" tabindex="-1" aria-labelledby="serviciosModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="serviciosModalLabel">Seleccionar Servicios Adicionales</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
              </div>
              <div class="modal-body">
                @foreach($servicios as $servicio)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="servicios_adicionales[]" value="{{ $servicio->id }}" id="servicio{{ $servicio->id }}">
                        <label class="form-check-label" for="servicio{{ $servicio->id }}">
                            {{ $servicio->nombre }} - ${{ $servicio->precio }}
                        </label>
                    </div>
                @endforeach
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary">Registrar Ticket</button>
    </form>
</div>

<!-- 🔹 Script AJAX para buscar cliente por placas -->
<script>
document.getElementById('placas').addEventListener('blur', function() {
    let placas = this.value.trim();
    if (placas !== '') {
        fetch("{{ route('tickets.buscarCliente') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ placas: placas })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cliente_nombre').value = data.cliente.nombre ?? '';
                document.getElementById('marca').value = data.cliente.marca ?? '';
                document.getElementById('modelo').value = data.cliente.modelo ?? '';
                document.getElementById('telefono').value = data.cliente.telefono ?? '';
                document.getElementById('correo').value = data.cliente.correo ?? '';
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    }
});
</script>
@endsection
