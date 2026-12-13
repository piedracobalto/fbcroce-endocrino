<?php

/*
|--------------------------------------------------------------------------
| Datos curriculares (fuente única)
|--------------------------------------------------------------------------
|
| Contenido público de la sección "Sobre mí". No incluye datos personales
| sensibles (DNI, CUIT, domicilio, fecha de nacimiento, estado civil).
|
*/

return [
    'formacion' => [
        [
            'titulo' => 'Médica',
            'institucion' => 'Facultad de Ciencias Médicas · Universidad de Buenos Aires (UBA)',
            'periodo' => '2011 – 2018',
            'detalle' => 'Promedio general 9,23',
        ],
        [
            'titulo' => 'Residencia en Endocrinología',
            'institucion' => 'Unidad Asistencial Dr. César Milstein · UBA',
            'periodo' => '2018 – 2022',
            'detalle' => 'Residencia completa en Endocrinología y Metabolismo',
        ],
        [
            'titulo' => 'Médica Especialista en Endocrinología',
            'institucion' => 'Facultad de Medicina · Universidad de Buenos Aires (UBA)',
            'periodo' => '2019 – 2022',
            'detalle' => 'Título expedido en octubre de 2024',
        ],
        [
            'titulo' => 'Especialista en Endocrinología',
            'institucion' => 'Ministerio de Salud de la Nación',
            'periodo' => '2022',
            'detalle' => 'Certificación conforme Ley N.º 17.132',
        ],
        [
            'titulo' => 'Maestría en Osteología y Metabolismo Mineral',
            'institucion' => 'Universidad del Salvador (USAL)',
            'periodo' => '2025 – 2026',
            'detalle' => 'Osteología y metabolismo mineral',
        ],
        [
            'titulo' => 'Formación Docente en Histología',
            'institucion' => 'Facultad de Medicina · Universidad de Buenos Aires (UBA)',
            'periodo' => '2013',
            'detalle' => 'Escuela de Formación Docente',
        ],
    ],

    'experiencia' => [
        [
            'rol' => 'Médica de planta',
            'lugar' => 'Hospital Ramos Mejía · Sector Metabolismo Fosfocálcico',
            'periodo' => 'Actualidad',
            'detalle' => 'Actividad asistencial en Metabolismo Fosfocálcico.',
            'actual' => true,
        ],
        [
            'rol' => 'Médica endocrinóloga de staff',
            'lugar' => 'IDIM',
            'periodo' => 'Febrero de 2026 – actualidad',
            'detalle' => 'Atención en consultorio de Endocrinología.',
            'actual' => true,
        ],
        [
            'rol' => 'Médica endocrinóloga de staff',
            'lugar' => 'OSDE',
            'periodo' => 'Julio de 2025 – actualidad',
            'detalle' => 'Atención en consultorio de Endocrinología.',
            'actual' => true,
        ],
        [
            'rol' => 'Médica subinvestigadora endocrinóloga',
            'lugar' => 'IDIM',
            'periodo' => 'Julio de 2025 – actualidad',
            'detalle' => 'Equipo de investigación clínica en Endocrinología y Metabolismo Fosfocálcico.',
            'actual' => true,
        ],
    ],

    'sociedades' => [
        [
            'nombre' => 'Sociedad Argentina de Endocrinología y Metabolismo (SAEM)',
            'periodo' => '2023 – actualidad',
            'detalle' => 'Socia titular desde mayo de 2023. Miembro del Departamento de Osteología y Metabolismo Fosfocálcico y de SAEM Joven.',
        ],
        [
            'nombre' => 'Asociación Argentina de Osteología y Metabolismo Mineral (AAOMM)',
            'periodo' => '2024 – actualidad',
            'detalle' => 'Miembro de la asociación.',
        ],
    ],
];
