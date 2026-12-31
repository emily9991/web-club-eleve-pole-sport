Tipo de consulta: {{ $tipoConsulta }}
@if ($sedeNombre)
Sede: {{ $sedeNombre }}
@endif
@if ($contacto->asunto)
Asunto: {{ $contacto->asunto }}
@endif

Nombre: {{ $contacto->nombre }}
Correo: {{ $contacto->email }}
Teléfono: {{ $contacto->telefono ?? 'No indicado' }}

Mensaje:
{{ $contacto->mensaje }}

---
Consentimiento de tratamiento de datos (Ley 1581 de 2012): {{ $contacto->consentimiento ? 'aceptado' : 'no aceptado' }}

Invitaciones a competencias y eventos: {{ !empty($contacto->acepta_avisos) ? 'SÍ acepta' : 'NO acepta' }}
