<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #{{ $ticket->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
        }
        .section {
            margin-bottom: 15px;
        }
        .section h3 {
            margin-bottom: 5px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table, th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Comprobante de Ticket</h2>
        <p>Ticket #{{ $ticket->id }}</p>
        <p>Fecha: {{ $ticket->fecha_hora }}</p>
    </div>

    <div class="section">
        <h3>Datos del Cliente</h3>
        <table>
            <tr>
                <th>Nombre</th>
                <td>{{ $ticket->cliente->nombre }}</td>
            </tr>
            <tr>
                <th>Placas</th>
                <td>{{ $ticket->cliente->placas }}</td>
            </tr>
            <tr>
                <th>Marca</th>
                <td>{{ $ticket->cliente->marca }}</td>
            </tr>
            <tr>
                <th>Modelo</th>
                <td>{{ $ticket->cliente->modelo }}</td>
            </tr>
            <tr>
                <th>Teléfono</th>
                <td>{{ $ticket->cliente->telefono }}</td>
            </tr>
            <tr>
                <th>Correo</th>
                <td>{{ $ticket->cliente->correo ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Datos del Paquete</h3>
        <table>
            <tr>
                <th>Paquete</th>
                <td>{{ $ticket->paquete->nombre }}</td>
            </tr>
            <tr>
                <th>Precio</th>
                <td>${{ number_format($ticket->paquete->precio,2) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Pago</h3>
        <table>
            <tr>
                <th>Forma de Pago</th>
                <td>{{ $ticket->forma_pago ?? 'Pendiente' }}</td>
            </tr>
            <tr>
                <th>Importe Recibido</th>
                <td>
                    @if($ticket->importe)
                        ${{ number_format($ticket->importe,2) }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Gracias por su preferencia</p>
    </div>
</body>
</html>
