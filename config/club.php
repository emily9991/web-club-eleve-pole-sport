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

    'disciplinas_detalle' => [
        'telas-aereas' => 'Disciplina artística y acrobática sobre telas suspendidas a 4–6 m con colchoneta de seguridad; evaluada bajo el sistema artístico (hasta 2 apoyos humanos).',
        'pole-art' => 'Modalidad artística en barra estática y giratoria (4 m, 45 mm), calificada sobre 100 pts; admite música con letra, vestuario temático, props y hasta 5 apoyos humanos.',
        'pole-sport' => 'Disciplina atlética en barra estática y giratoria (elementos esenciales, acrobáticos hasta 27 pts, composición artística hasta 10 pts y deducciones); música instrumental y vestuario estricto.',
        'pendulo' => 'Propuesta base (pendiente de validación con el club, no incluida en APSWL): modalidad aérea enfocada en impulso, fluidez, control corporal y composición coreográfica.',
        'aro-aereo' => 'Disciplina aérea en aro metálico sin forrar de un punto (70, 80, 90 cm o 1 m) con colchoneta; evaluación artística y técnica con hasta 2 apoyos humanos.',
    ],

    'disciplinas_fichas' => [
        'telas-aereas' => [
            'resumen' => 'Disciplina artística y acrobática sobre telas suspendidas a 4–6 m con colchoneta de seguridad; evaluada bajo el sistema artístico (hasta 2 apoyos humanos).',
            'puntos' => [
                'Aparato y altura: telas nuevas suspendidas a 4–6 m con colchoneta de seguridad.',
                'Evaluación: sistema artístico (coreografía, propuesta de movimiento, originalidad y ejecución técnica).',
                'Apoyos humanos: hasta 2 en la rutina.',
            ],
            'nota' => 'Base técnica: reglamentos APSWL.',
        ],
        'pole-art' => [
            'resumen' => 'Modalidad artística en barra estática y giratoria (4 m, 45 mm), calificada sobre 100 pts; admite música con letra, vestuario temático, props y hasta 5 apoyos humanos.',
            'puntos' => [
                'Aparato: tubo estático y giratorio de 4 m de altura y 45 mm de diámetro.',
                'Puntaje: sobre 100 pts (coreografía, propuesta, originalidad, ejecución y calidad).',
                'Reglas escénicas: música con letra, vestuario temático, utilería (props) y hasta 5 apoyos humanos en individual.',
            ],
            'nota' => 'Base técnica: reglamentos APSWL.',
        ],
        'pole-sport' => [
            'resumen' => 'Disciplina atlética en barra estática y giratoria (elementos esenciales, acrobáticos hasta 27 pts, composición artística hasta 10 pts y deducciones); música instrumental y vestuario estricto.',
            'puntos' => [
                'Elementos esenciales: flexibilidad, fuerza y giros con códigos (0.1 a 1.0) y bonificaciones.',
                'Elementos acrobáticos: capturas, re-grips, flips, drops, saltos y subidas (máx. 27 pts).',
                'Composición artística (máx. 10 pts) y deducciones técnicas (base 40 pts); música instrumental y vestuario estricto.',
            ],
            'nota' => 'Base técnica: reglamentos APSWL (hasta 100 pts según división).',
        ],
        'pendulo' => [
            'resumen' => 'Propuesta base (pendiente de validación con el club, no incluida en APSWL): modalidad aérea enfocada en impulso, fluidez, control corporal y composición coreográfica.',
            'puntos' => [
                'Enfoque: movimiento pendular, impulso, fluidez y transiciones dinámicas.',
                'Composición: control corporal y estructura coreográfica.',
            ],
            'nota' => 'Borrador pendiente de validación con el club.',
        ],
        'aro-aereo' => [
            'resumen' => 'Disciplina aérea en aro metálico sin forrar de un punto (70, 80, 90 cm o 1 m) con colchoneta; evaluación artística y técnica con hasta 2 apoyos humanos.',
            'puntos' => [
                'Aparato: aro metálico sin forrar de un punto (70, 80, 90 cm o 1 m) con colchoneta.',
                'Evaluación: sistema artístico y ejecución técnica, control, resistencia y transiciones.',
                'Apoyos humanos: hasta 2 en escena.',
            ],
            'nota' => 'Base técnica: reglamentos APSWL.',
        ],
    ],

    'disciplinas_media' => [
        'telas-aereas' => [
            ['tipo' => 'imagen', 'src' => 'img/disciplinas/Telas acrobáticas, Festival Distrito A 2025.jpeg', 'alt' => 'Telas acrobáticas en Festival Distrito A 2025'],
            ['tipo' => 'imagen', 'src' => 'img/disciplinas/Telas acrobáticas, Festival Distrito A 2025-2.jpeg', 'alt' => 'Secuencia en telas acrobáticas, Festival Distrito A 2025'],
        ],
        'pole-art' => [
            ['tipo' => 'imagen', 'src' => 'img/disciplinas/pole-art-2026-agosto-29-30-distrito-a-competencia-04.jpg', 'alt' => 'Presentación de Pole Art en competencia Distrito A'],
        ],
        'pole-sport' => [
            ['tipo' => 'imagen', 'src' => 'img/disciplinas/Pole sport, Festival Distrito A 2025 (1).jpeg', 'alt' => 'Pole Sport en Festival Distrito A 2025'],
        ],
        'pendulo' => [],
        'aro-aereo' => [],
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
