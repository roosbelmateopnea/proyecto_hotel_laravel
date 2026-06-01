<?php

namespace App\Http\Controllers\User\Reports;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use Barryvdh\DomPDF\Facade\Pdf;

use BaconQrCode\Writer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;

class PdfController extends Controller
{
    public function reserva($id)
    {
        $reserva = Reserva::with([
            'usuario',
            'habitacion'
        ])->findOrFail($id);

        if($reserva->id_usuario != auth()->id()){
            abort(403);
        }

        // CORREGIDO: Se cambió 'numero' por 'num_habitacion' para que coincida con tu base de datos/vista
        $textoQR =
            "HOTEL LUXURY | ".
            "Reserva #".$reserva->id.
            " | Cliente: ".$reserva->usuario->name.
            " | Habitacion: ".($reserva->habitacion->num_habitacion ?? 'N/A').
            " | Total: ".$reserva->precio;

        $renderer = new ImageRenderer(
            new RendererStyle(220),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        // CORREGIDO: Se le añade el prefijo data:image/svg+xml;base64 para que DomPDF sepa que es un SVG renderizable
        $qr = 'data:image/svg+xml;base64,' . base64_encode(
            $writer->writeString($textoQR)
        );

        $pdf = Pdf::loadView(
            'user.reports.pdf',
            compact(
                'reserva',
                'qr'
            )
        );

        return $pdf->download(
            'Reserva_'.$reserva->id.'.pdf'
        );
    }
}