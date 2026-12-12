<?php

namespace App\Mail;

use App\Models\Cliente;   // el import correcto
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NuevoClienteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Cliente $cliente
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✦ Nuevo cliente registrado · ' . $this->cliente->nombre,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.nuevo-cliente',
        );
    }
}