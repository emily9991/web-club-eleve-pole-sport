<?php

return [
    'whatsapp' => env('CLUB_WHATSAPP'),

    // CIFRAS PROVISIONALES: confirmar con el club antes de publicar.
    'indicadores' => [
        ['numero' => '50+',  'etiqueta' => 'Podios nacionales'],
        ['numero' => '5',    'etiqueta' => 'Atletas mundiales'],
        ['numero' => '20+',  'etiqueta' => 'Barras certificadas'],
        ['numero' => '100+', 'etiqueta' => 'Miembros activos'],
    ],

    'navegacion' => [
        'inicio'   => ['bi-house-door', 'Inicio', 'inicio'],
        'atletas'  => ['bi-person-arms-up', 'Atletas', 'atleta*'],
        'eventos'  => ['bi-calendar-event', 'Eventos', 'eventos*'],
        'galeria'  => ['bi-images', 'Galería', 'galeria*'],
        'contacto' => ['bi-envelope', 'Contactos', 'contacto*'],
        'menu'     => ['bi-grid', 'Menú', 'menu*'],
    ],

    'disciplinas' => [
        'telas-aereas' => 'Telas aéreas',
        'pole-art'     => 'Pole Art',
        'pole-sport'   => 'Pole Sport',
        'pendulo'      => 'Péndulo',
        'aro-aereo'    => 'Aro aéreo',
    ],

    'categorias' => [
        'elite-senior'    => 'Élite Senior',
        'pole-art'        => 'Pole Art & Coreografía',
        'fuerza-estatica' => 'Fuerza Estática',
        'juvenil'         => 'Juvenil Promesas',
    ],

    'tipos_consulta' => [
        'general'   => 'Información general',
        'afiliacion' => 'Afiliación',
        'eventos'   => 'Eventos',
        'alianzas'  => 'Alianzas y prensa',
        'otro'      => 'Otro',
    ],

    // SEDES: llenar con los datos reales del club (clave => nombre y ciudad).
    // Mientras esté vacío, el formulario no mostrará el selector de sede.
    'sedes' => [
        // 'clave-sede' => 'Nombre de la sede, Ciudad',
    ],
];
