<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #222;
            margin: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .line {
            border-bottom: 2px solid #0d6efd;
            margin-top: 15px;
        }

        .section {
            background: #efefef;
            padding: 8px;
            font-weight: bold;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .label {
            width: 35%;
            background: #fafafa;
            font-weight: bold;
        }

        .total {
            margin-top: 25px;
            font-size: 20px;
            color: #198754;
            font-weight: bold;
        }

        .qr-box {
            margin-top: 35px;
            text-align: center;
        }

        .qr-box img {
            width: 120px;
            display: inline-block;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #777;
            font-size: 11px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1 style="color:#0a1f44; margin: 0;">HOTEL LUXURY</h1>
        <h3 style="color:#C9A84C; margin: 5px 0;">COMPROBANTE OFICIAL DE RESERVA</h3>
        <p style="margin: 5px 0;">Ibagué - Tolima - Colombia</p>
        <div class="line"></div>
    </div>

    <div class="section">INFORMACIÓN DEL CLIENTE</div>
    <table>
        <tr>
            <td class="label">Nombre</td>
            <td>{{ $reserva->usuario->name ?? 'N/A' }} {{ $reserva->usuario->last_name ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Correo</td>
            <td>{{ $reserva->usuario->email ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="section">DETALLES DE LA RESERVA</div>
    <table>
        <tr>
            <td class="label">Referencia</td>
            <td>#{{ $reserva->id }}</td>
        </tr>
        <tr>
            <td class="label">Habitación</td>
            <td>Hab. #{{ $reserva->habitacion->num_habitacion ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Tipo Habitación</td>
            <td>{{ $reserva->habitacion->categoria->nombre ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Entrada</td>
            <td>{{ \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Salida</td>
            <td>{{ \Carbon\Carbon::parse($reserva->fecha_final)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Personas</td>
            <td>{{ $reserva->num_personas ?? 1 }}</td>
        </tr>
        <tr>
            <td class="label">Método Pago</td>
            <td>{{ $reserva->metodoPago->nombre ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Estado</td>
            <td>{{ ucfirst($reserva->estado ?? 'Confirmada') }}</td>
        </tr>
    </table>

    <div class="total">
        TOTAL PAGADO: ${{ number_format($reserva->precio, 0, ',', '.') }}
    </div>

    <div class="qr-box">
        @if(isset($qr))
            <img src="{{ $qr }}" alt="Código QR">
        @endif
        <p style="margin-top: 8px; color: #555; font-size: 12px;">
            Código QR de validación
        </p>
    </div>

    <div class="footer">
        Este documento es un comprobante válido de reserva hotelera.
        <br>
        © 2026 Hotel Luxury
    </div>

</body>
</html>