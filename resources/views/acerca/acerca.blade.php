@extends('home')

@php
    $cv = require resource_path('data/cv.php');

    // Formación: primero lo más reciente (orden descendente por año de finalización)
    $formacion = collect($cv['formacion'])
        ->sortByDesc(function ($item) {
            preg_match_all('/\d{4}/', $item['periodo'], $matches);
            $years = array_map('intval', $matches[0] ?: [0]);
            $inicio = $years[0] ?? 0;
            $fin = end($years) ?: $inicio;

            return $fin * 10000 + $inicio;
        })
        ->values();
@endphp

@section('content')
<div class="mx-auto max-w-5xl">

    {{-- PRESENTACIÓN --}}
    <div class="mb-12 grid gap-8 md:grid-cols-[280px_minmax(0,1fr)] md:items-center">
        <div class="relative mx-auto w-full max-w-[280px]">
            <div class="absolute -inset-3 rotate-2 rounded-3xl bg-color_principal/10"></div>
            <img
                src="{{ asset('img/sobre-mi-endo.webp') }}"
                alt="Dra. Florencia Belén Croce en el congreso YO ENDO"
                class="relative aspect-[4/5] w-full rounded-2xl object-cover"
            >
        </div>

        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-color_principal">Sobre mí 🌿</p>
            <h2 class="mb-2 text-3xl font-bold leading-tight text-color_tipografia md:text-4xl">
                Dra. Florencia Belén Croce
            </h2>
            <p class="mb-4 font-medium text-color_principal">
                Médica especialista en Endocrinología · Osteología y metabolismo mineral
            </p>

            <p class="mb-3 text-justify text-gray-600">
                Soy médica egresada de la Universidad de Buenos Aires (UBA) y especialista universitaria en Endocrinología por la misma institución. Realicé mi residencia en Endocrinología y Metabolismo en la Unidad Asistencial Dr. César Milstein y la Maestría en Osteología y Metabolismo Mineral en la Universidad del Salvador (USAL).
            </p>
            <p class="mb-4 text-justify text-gray-600">
                Actualmente me desempeño como médica de planta en el Hospital Ramos Mejía, en el sector de Metabolismo Fosfocálcico. Desarrollo actividad asistencial en consultorio, con atención en osteología, obesidad y endocrinología general.
            </p>

            <div class="flex flex-wrap gap-2">
                <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1 text-xs font-medium text-color_tipografia">Endocrinología · UBA</span>
                <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1 text-xs font-medium text-color_tipografia">Osteología y metabolismo mineral</span>
                <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1 text-xs font-medium text-color_tipografia">SAEM</span>
                <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1 text-xs font-medium text-color_tipografia">AAOMM</span>
            </div>
        </div>
    </div>

    {{-- FORMACIÓN --}}
    <section class="mb-12">
        <div class="mb-5 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 2.25 8.25 12 13.5l9.75-5.25L12 3Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 10.5v5.25c0 1.24 2.686 2.25 6 2.25s6-1.01 6-2.25V10.5M21.75 8.25v6" />
                </svg>
            </span>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-color_principal">Trayectoria</p>
                <h3 class="text-xl font-bold text-color_tipografia md:text-2xl">Formación académica</h3>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($formacion as $item)
                <div class="rounded-2xl border border-color_principal/15 bg-color_fondo/40 p-5 transition hover:border-color_principal/40 hover:shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <h4 class="font-semibold leading-snug text-color_tipografia">{{ $item['titulo'] }}</h4>
                        <span class="rounded-full border border-color_principal/20 bg-white px-3 py-0.5 text-xs font-medium text-color_principal">{{ $item['periodo'] }}</span>
                    </div>
                    <p class="mt-2 text-sm text-gray-600">{{ $item['institucion'] }}</p>
                    @if (!empty($item['detalle']))
                        <p class="mt-1 text-xs text-gray-500">{{ $item['detalle'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- EXPERIENCIA --}}
    <section class="mb-12">
        <div class="mb-5 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v1.5M4.5 6.75h15A1.5 1.5 0 0 1 21 8.25v10.5a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.75V8.25a1.5 1.5 0 0 1 1.5-1.5Z" />
                </svg>
            </span>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-color_principal">Trayectoria</p>
                <h3 class="text-xl font-bold text-color_tipografia md:text-2xl">Experiencia profesional</h3>
            </div>
        </div>

        <ol class="relative ml-3 space-y-8 border-l border-color_principal/20">
            @foreach ($cv['experiencia'] as $item)
                <li class="relative pl-6">
                    <span class="absolute -left-[7px] top-2 h-3.5 w-3.5 rounded-full bg-color_principal ring-4 ring-white"></span>
                    <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                        <h4 class="font-semibold text-color_tipografia">{{ $item['rol'] }}</h4>
                        <span class="text-xs font-medium {{ $item['actual'] ? 'rounded-full bg-color_icono/25 px-3 py-0.5 text-color_tipografia' : 'text-gray-500' }}">
                            {{ $item['periodo'] }}
                        </span>
                    </div>
                    <p class="text-sm font-medium text-color_principal">{{ $item['lugar'] }}</p>
                    <p class="mt-1 text-sm text-gray-600">{{ $item['detalle'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- SOCIEDADES --}}
    <section class="mb-12">
        <div class="mb-5 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.09 9.09 0 0 0 3.74.66 12.03 12.03 0 0 0-1.29-2.47 6 6 0 0 0-3.66-2.65M18 18.72v-1.5a5.25 5.25 0 0 0-1.05-3.15M18 18.72a3 3 0 0 0 .14.91M15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Zm4.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 9.72a9.09 9.09 0 0 1-3.74.66 12.03 12.03 0 0 1 1.29-2.47 6 6 0 0 1 3.66-2.65M6 18.72v-1.5a5.25 5.25 0 0 1 1.05-3.15M6 18.72a3 3 0 0 1-.14.91M8.25 9a3.75 3.75 0 0 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </span>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-color_principal">Institucional</p>
                <h3 class="text-xl font-bold text-color_tipografia md:text-2xl">Sociedades científicas</h3>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($cv['sociedades'] as $item)
                <div class="rounded-2xl border border-color_principal/15 bg-color_principal/5 p-6">
                    <h4 class="font-semibold leading-snug text-color_tipografia">{{ $item['nombre'] }}</h4>
                    <p class="mb-3 mt-1 text-xs font-medium uppercase tracking-wide text-color_principal">{{ $item['periodo'] }}</p>
                    <p class="text-sm text-gray-600">{{ $item['detalle'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <div class="flex flex-col items-start justify-between gap-4 rounded-2xl bg-color_principal p-6 text-white md:flex-row md:items-center md:p-8">
        <div>
            <p class="text-xl font-semibold">¿Querés coordinar una consulta?</p>
            <p class="mt-1 text-sm text-white/80">Atención presencial en Barracas (CABA) y virtual para todo el país.</p>
        </div>
        <a href="{{ route('contacto') }}"
           class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-color_principal transition hover:bg-color_fondo">
            Contactame
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</div>
@endsection
