<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Reserva;

class ReservaMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $nombre;
    public Reserva $reserva;

    public function __construct(string $nombre, Reserva $reserva)
    {
        $this->nombre  = $nombre;
        $this->reserva = $reserva;
    }

    public function build()
    {
        return $this->subject('✅ Confirmación de Reserva — Hotel Luxury')
                    ->view('emails.reserva');
    }
}