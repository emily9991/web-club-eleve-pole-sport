<?php

namespace App\Mail;

use App\Models\Contacto;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactoRecibido extends Mailable
{
    public function __construct(public Contacto $contacto)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->contacto->email, $this->contacto->nombre)],
            subject: 'Nueva consulta (' . $this->tipoConsulta() . '): ' . $this->contacto->nombre,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.contacto',
            with: [
                'tipoConsulta' => $this->tipoConsulta(),
                'sedeNombre'   => config('club.sedes.' . $this->contacto->sede),
            ],
        );
    }

    private function tipoConsulta(): string
    {
        return config('club.tipos_consulta.' . $this->contacto->tipo_consulta)
            ?? $this->contacto->tipo_consulta;
    }
}
