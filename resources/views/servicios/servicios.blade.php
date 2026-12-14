@extends('home')

@php
    $areas = [
        [
            'titulo' => 'Osteología y metabolismo mineral',
            'descripcion' => 'Osteoporosis, osteopenia, fracturas por fragilidad, alteraciones del metabolismo del calcio y fósforo, hiperparatiroidismo, hipoparatiroidismo, déficit de vitamina D y enfermedades óseas poco frecuentes, como osteomalacia, raquitismo e hipofosfatasia.',
        ],
        [
            'titulo' => 'Tiroides',
            'descripcion' => 'Hipotiroidismo, hipertiroidismo, nódulos tiroideos y enfermedades autoinmunes tiroideas.',
        ],
        [
            'titulo' => 'Metabolismo y nutrición',
            'descripcion' => 'Diabetes mellitus, resistencia a la insulina, obesidad y alteraciones del perfil lipídico.',
        ],
        [
            'titulo' => 'Salud hormonal y reproductiva',
            'descripcion' => 'Síndrome de ovario poliquístico, alteraciones del ciclo menstrual, climaterio y menopausia, alteraciones de la libido y trastornos hormonales masculinos.',
        ],
        [
            'titulo' => 'Hipófisis y glándulas suprarrenales',
            'descripcion' => 'Hiperprolactinemia, prolactinomas, acromegalia, enfermedad de Cushing e insuficiencia suprarrenal.',
        ],
        [
            'titulo' => 'Alteraciones hormonales de la piel y el cabello',
            'descripcion' => 'Hirsutismo, acné y caída del cabello de origen hormonal.',
        ],
    ];
@endphp

@section('content')
<div class="mx-auto max-w-5xl">

    {{-- ENCABEZADO --}}
    <x-page-header
        eyebrow="Servicios"
        title="Consultas presenciales y virtuales"
        subtitle="Endocrinología y metabolismo, con especial interés en la salud ósea y el metabolismo mineral."
    >
        <div class="flex flex-wrap justify-center gap-2 text-xs font-medium text-color_tipografia">
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Barracas (CABA)</span>
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Virtual en todo el país</span>
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Atención particular · consultar prepagas</span>
        </div>
    </x-page-header>

    {{-- FOTOS --}}
    <div class="mb-10 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="h-56 overflow-hidden rounded-2xl bg-gray-100 sm:h-64">
            <img
                src="{{ asset('img/oficina.webp') }}"
                alt="Consultorio"
                class="h-full w-full object-cover"
            >
        </div>
        <div class="h-56 overflow-hidden rounded-2xl bg-gray-100 sm:h-64">
            <img
                src="{{ asset('img/oficina-doctora.webp') }}"
                alt="Atención en consultorio"
                class="h-full w-full object-cover"
            >
        </div>
    </div>

    {{-- QUÉ ES LA ENDOCRINOLOGÍA --}}
    <div class="mb-12 rounded-2xl border border-color_principal/15 bg-color_principal/5 p-6 md:p-8">
        <div class="flex items-start gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-color_principal shadow-sm">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </span>
            <div>
                <h3 class="text-lg font-bold text-color_tipografia md:text-xl">¿Qué es la endocrinología?</h3>
                <p class="mt-2 text-gray-600">
                    La endocrinología es la especialidad médica dedicada al estudio, diagnóstico y tratamiento de las enfermedades del sistema endocrino y del metabolismo. Las hormonas intervienen en numerosas funciones del organismo, como el crecimiento, la reproducción, el metabolismo energético y la salud ósea.
                </p>
            </div>
        </div>
    </div>

    {{-- ÁREAS DE ATENCIÓN --}}
    <section>
        <div class="mb-5 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </span>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-color_principal">Especialidades</p>
                <h3 class="text-xl font-bold text-color_tipografia md:text-2xl">Áreas de atención</h3>
            </div>
        </div>

        <p class="mb-5 max-w-3xl text-gray-600">
            Me dedico al diagnóstico, tratamiento y seguimiento de enfermedades endocrinas y metabólicas, con especial interés en la salud ósea y el metabolismo mineral.
        </p>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($areas as $area)
                <article class="rounded-2xl border border-color_principal/15 bg-color_fondo/40 p-5 transition hover:border-color_principal/40 hover:shadow-sm">
                    <h4 class="font-semibold text-color_tipografia">{{ $area['titulo'] }}</h4>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $area['descripcion'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <div class="mt-10 flex flex-col items-start justify-between gap-4 rounded-2xl bg-color_principal p-6 text-white md:flex-row md:items-center md:p-8">
        <div>
            <p class="text-xl font-semibold">¿Querés coordinar una consulta?</p>
            <p class="mt-1 text-sm text-white/80">Atención presencial en Barracas (CABA) y virtual para todo el país.</p>
        </div>
        <a href="{{ route('contacto') }}"
           class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-color_principal transition hover:bg-color_fondo focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-color_principal">
            Solicitar turno
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</div>
@endsection
