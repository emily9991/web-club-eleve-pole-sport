Nombre: {{ $contacto->nombre }}
Correo: {{ $contacto->email }}
Teléfono: {{ $contacto->telefono ?? 'No indicado' }}

Mensaje:
{{ $contacto->mensaje }}
