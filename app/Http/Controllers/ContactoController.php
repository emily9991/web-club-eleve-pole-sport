<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactoRequest;
use App\Mail\ContactoRecibido;
use App\Models\Contacto;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactoController extends Controller
{
    public function create()
    {
        return view('contacto');
    }

    public function store(ContactoRequest $request)
    {
        $contacto = Contacto::create(array_merge($request->safe()->only(['nombre', 'email', 'telefono', 'tipo_consulta', 'sede', 'asunto', 'mensaje']), ['consentimiento' => true,
            'acepta_avisos' => $request->boolean('acepta_avisos')]));

        try {
            Mail::to(config('mail.destino_contacto'))->send(new ContactoRecibido($contacto));
            $contacto->update(['enviado_correo' => true]);
        } catch (\Throwable $e) {
            Log::error('Contacto: error al enviar el correo - ' . $e->getMessage());
        }

        return redirect()->route('contacto')->with('exito', true);
    }
}
