<!DOCTYPE html>
<html>
<body>
<div style="font-family:Georgia,serif;max-width:620px;margin:auto;border:1px solid #ddd;border-radius:12px;overflow:hidden;">
    <div style="background:linear-gradient(135deg,#0a1f44,#1a3a6b);padding:40px 30px;text-align:center;">
        <h1 style="color:#C9A84C;margin:0;font-size:28px;letter-spacing:3px;">✦ HOTEL LUXURY ✦</h1>
        <p style="color:#a8c0e0;margin:8px 0 0;font-size:13px;letter-spacing:2px;">CONFIRMACIÓN DE RESERVA</p>
    </div>
    <div style="height:4px;background:linear-gradient(90deg,#C9A84C,#f0d080,#C9A84C);"></div>
    <div style="padding:40px 35px;background:#ffffff;">
        <h2 style="color:#0a1f44;font-size:22px;margin-top:0;">Estimado/a <span style="color:#C9A84C;">{{ $nombre }}</span>,</h2>
        <p style="color:#444;font-size:15px;line-height:1.8;">Su reserva ha sido registrada exitosamente.</p>
        <div style="background:#f4f7fc;border-left:4px solid #C9A84C;padding:25px;border-radius:6px;margin:25px 0;">
            <p style="color:#0a1f44;font-weight:bold;margin:0 0 15px;font-size:16px;">📋 DETALLES DE SU RESERVA</p>
            <table style="width:100%;border-collapse:collapse;">
                <tr style="border-bottom:1px solid #dde3ee;">
                    <td style="padding:12px 5px;color:#0a1f44;font-weight:bold;">🛏️ Habitación</td>
                    <td style="padding:12px 5px;color:#555;">Hab. #{{ $reserva->habitacion->num_habitacion ?? 'N/A' }}</td>
                </tr>
                <tr style="border-bottom:1px solid #dde3ee;">
                    <td style="padding:12px 5px;color:#0a1f44;font-weight:bold;">📅 Fecha Inicio</td>
                    <td style="padding:12px 5px;color:#555;">{{ $reserva->fecha_inicio }}</td>
                </tr>
                <tr style="border-bottom:1px solid #dde3ee;">
                    <td style="padding:12px 5px;color:#0a1f44;font-weight:bold;">📅 Fecha Final</td>
                    <td style="padding:12px 5px;color:#555;">{{ $reserva->fecha_final }}</td>
                </tr>
                <tr style="border-bottom:1px solid #dde3ee;">
                    <td style="padding:12px 5px;color:#0a1f44;font-weight:bold;">👥 Personas</td>
                    <td style="padding:12px 5px;color:#555;">{{ $reserva->num_personas }}</td>
                </tr>
                <tr>
                    <td style="padding:12px 5px;color:#0a1f44;font-weight:bold;">💰 Total</td>
                    <td style="padding:12px 5px;color:#C9A84C;font-size:16px;font-weight:bold;">${{ number_format($reserva->precio, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
        <div style="text-align:center;margin-top:35px;">
            <a href="{{ url('/') }}" style="background:linear-gradient(135deg,#0a1f44,#1a3a6b);color:#C9A84C;padding:14px 40px;border-radius:6px;text-decoration:none;font-size:15px;border:1px solid #C9A84C;">
                VER MIS RESERVAS
            </a>
        </div>
    </div>
    <div style="height:4px;background:linear-gradient(90deg,#C9A84C,#f0d080,#C9A84C);"></div>
    <div style="background:#0a1f44;padding:20px;text-align:center;">
        <p style="color:#C9A84C;font-size:12px;margin:0;">© 2026 Hotel Luxury — Todos los derechos reservados</p>
        <p style="color:#a8c0e0;font-size:11px;margin:5px 0 0;">Este correo es generado automáticamente, por favor no responder.</p>
    </div>
</div>
</body>
</html>