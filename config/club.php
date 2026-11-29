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

    'categorias' => [
        'elite-senior'    => 'Élite Senior',
        'pole-art'        => 'Pole Art & Coreografía',
        'fuerza-estatica' => 'Fuerza Estática',
        'juvenil'         => 'Juvenil Promesas',
    ],
];
