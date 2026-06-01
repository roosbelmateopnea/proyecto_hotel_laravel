<table style="width:100%; border-collapse:collapse; font-family:Arial,sans-serif; font-size:13px;" cellpadding="0" cellspacing="0">

    <thead>

        <tr>
            <th colspan="10" style="
                background-color: #0a1f44;
                color: #C9A84C;
                font-size: 15px;
                font-weight: bold;
                text-align: center;
                padding: 14px;
                letter-spacing: 1px;
            ">
                REPORTE GENERAL DE RESERVAS — HOTEL LUXURY
            </th>
        </tr>

        <tr>
            <th colspan="10" style="
                background-color: #C9A84C;
                color: #0a1f44;
                font-size: 11px;
                text-align: center;
                padding: 6px;
                font-weight: bold;
            ">
                PANEL DE ADMINISTRACIÓN — {{ now()->format('d/m/Y H:i') }}
            </th>
        </tr>

        <tr style="background-color: #0a1f44; color: #ffffff;">
            <th style="padding:10px; text-align:center; border:1px solid #0a1f44;">ID</th>
            <th style="padding:10px; text-align:left; border:1px solid #0a1f44;">Cliente</th>
            <th style="padding:10px; text-align:center; border:1px solid #0a1f44;">N° Documento</th>
            <th style="padding:10px; text-align:left; border:1px solid #0a1f44;">Correo</th>
            <th style="padding:10px; text-align:center; border:1px solid #0a1f44;">Habitación</th>
            <th style="padding:10px; text-align:center; border:1px solid #0a1f44;">Tipo</th>
            <th style="padding:10px; text-align:center; border:1px solid #0a1f44;">Estado</th>
            <th style="padding:10px; text-align:center; border:1px solid #0a1f44;">Fecha Entrada</th>
            <th style="padding:10px; text-align:center; border:1px solid #0a1f44;">Fecha Salida</th>
            <th style="padding:10px; text-align:center; border:1px solid #0a1f44;">Total</th>
        </tr>

    </thead>

    <tbody>
        @php $totalGeneral = 0; @endphp
        @forelse($reservas as $i => $reserva)
        @php $totalGeneral += $reserva->precio; @endphp
        <tr style="background-color: {{ $i % 2 == 0 ? '#fcfcfc' : '#ffffff' }};">

            <td style="padding:9px; text-align:center; border:1px solid #ddd; font-weight:bold; color:#0a1f44;">
                #{{ $reserva->id }}
            </td>

            <td style="padding:9px; border:1px solid #ddd;">
                {{ $reserva->usuario->name ?? 'N/A' }} {{ $reserva->usuario->last_name ?? '' }}
            </td>

            <td style="padding:9px; text-align:center; border:1px solid #ddd; color:#555;">
                {{ $reserva->usuario->document_number ?? 'N/A' }}
            </td>

            <td style="padding:9px; border:1px solid #ddd; color:#555;">
                {{ $reserva->usuario->email ?? 'N/A' }}
            </td>

            <td style="padding:9px; text-align:center; border:1px solid #ddd;">
                Hab. #{{ $reserva->habitacion->num_habitacion ?? 'N/A' }}
            </td>

            <td style="padding:9px; text-align:center; border:1px solid #ddd;">
                {{ $reserva->habitacion->categoria->nombre ?? 'N/A' }}
            </td>

            <td style="padding:9px; text-align:center; border:1px solid #ddd; font-weight:bold;
                @if($reserva->estado == 'activa') color:#155724; background-color:#d4edda;
                @elseif($reserva->estado == 'pendiente') color:#856404; background-color:#fff3cd;
                @else color:#721c24; background-color:#f8d7da; @endif">
                {{ ucfirst($reserva->estado) }}
            </td>

            <td style="padding:9px; text-align:center; border:1px solid #ddd;">
                {{ $reserva->fecha_inicio ? \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y') : 'N/A' }}
            </td>

            <td style="padding:9px; text-align:center; border:1px solid #ddd;">
                {{ $reserva->fecha_final ? \Carbon\Carbon::parse($reserva->fecha_final)->format('d/m/Y') : 'N/A' }}
            </td>

            <td style="padding:9px; text-align:center; border:1px solid #ddd; font-weight:bold; color:#155724;">
                ${{ number_format($reserva->precio, 0, ',', '.') }}
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="10" style="padding:20px; text-align:center; color:#888; font-style:italic; border:1px solid #ddd;">
                No hay reservas registradas.
            </td>
        </tr>
        @endforelse
    </tbody>

    <tfoot>
        <tr>
            <td colspan="9" style="
                padding:12px;
                text-align:center;
                background-color:#0a1f44;
                color:#C9A84C;
                font-weight:bold;
                font-size:13px;
                border-top:2px solid #C9A84C;
            ">
                TOTAL RESERVAS REGISTRADAS: {{ $reservas->count() }}
            </td>
            <td style="
                padding:12px;
                text-align:center;
                background-color:#C9A84C;
                color:#0a1f44;
                font-weight:bold;
                font-size:14px;
                border-top:2px solid #0a1f44;
            ">
                ${{ number_format($totalGeneral, 0, ',', '.') }}
            </td>
        </tr>
    </tfoot>

</table>