@extends('home')

@section('content')
<div class="mx-auto max-w-5xl">

    {{-- LOGO --}}
    <div class="mb-8 flex justify-center">
        <img
            src="{{ asset('img/logo-lockup.webp') }}"
            alt="Dra. Florencia Croce · Endocrinología"
            class="w-56 object-contain md:w-64"
        >
    </div>

    {{-- HERO --}}
    <div class="grid gap-8 md:grid-cols-[1.05fr_1fr] md:items-center">
        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-color_principal">Endocrinología y metabolismo</p>
            <h2 class="mb-2 text-3xl font-bold leading-tight text-color_tipografia md:text-4xl">
                Atención endocrinológica personalizada
            </h2>
            <p class="font-medium text-color_principal">
                Diagnóstico y tratamiento de enfermedades endocrinas, con especial interés en la salud ósea y el metabolismo mineral.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('contacto') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-color_principal px-6 py-3 text-sm font-semibold text-white transition hover:bg-color_principal/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
                    Solicitar turno
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
                <a href="{{ route('servicios') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-color_principal/30 px-6 py-3 text-sm font-semibold text-color_principal transition hover:bg-color_principal/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
                    Ver servicios
                </a>
            </div>

            <div class="mt-7 flex flex-wrap gap-2">
                <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1 text-xs font-medium text-color_tipografia">Osteología</span>
                <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1 text-xs font-medium text-color_tipografia">Metabolismo mineral</span>
                <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1 text-xs font-medium text-color_tipografia">Tiroides</span>
                <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1 text-xs font-medium text-color_tipografia">Diabetes y obesidad</span>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-md">
            <div class="absolute -inset-3 -rotate-2 rounded-3xl bg-color_principal/10"></div>
            <img
                src="{{ asset('img/oficina-doctora.webp') }}"
                alt="Dra. Florencia Croce en su consultorio"
                class="relative aspect-[4/3] w-full rounded-2xl object-cover"
            >
            <div class="absolute bottom-4 left-4 rounded-full bg-white/95 px-4 py-2 text-xs font-medium text-color_tipografia shadow-md">
                Presencial en Barracas · Virtual en todo el país
            </div>
        </div>
    </div>

    {{-- ACCESOS RÁPIDOS --}}
    <div class="mt-12 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('servicios') }}"
           class="group rounded-2xl border border-color_principal/15 bg-color_fondo/40 p-5 transition hover:border-color_principal/40 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
            <div class="mb-3 flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <svg class="h-4 w-4 text-color_principal transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </div>
            <h3 class="font-semibold text-color_tipografia">Osteología</h3>
            <p class="mt-1 text-sm text-gray-600">Salud ósea, osteoporosis y metabolismo mineral.</p>
        </a>

        <a href="{{ route('servicios') }}"
           class="group rounded-2xl border border-color_principal/15 bg-color_fondo/40 p-5 transition hover:border-color_principal/40 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
            <div class="mb-3 flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 14.25 2.25 12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                    </svg>
                </span>
                <svg class="h-4 w-4 text-color_principal transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </div>
            <h3 class="font-semibold text-color_tipografia">Tiroides</h3>
            <p class="mt-1 text-sm text-gray-600">Hipotiroidismo, hipertiroidismo y nódulos tiroideos.</p>
        </a>

        <a href="{{ route('servicios') }}"
           class="group rounded-2xl border border-color_principal/15 bg-color_fondo/40 p-5 transition hover:border-color_principal/40 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
            <div class="mb-3 flex items-center justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                    </svg>
                </span>
                <svg class="h-4 w-4 text-color_principal transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </div>
            <h3 class="font-semibold text-color_tipografia">Metabolismo</h3>
            <p class="mt-1 text-sm text-gray-600">Diabetes, resistencia a la insulina y obesidad.</p>
        </a>
    </div>

    {{-- BANDA CONGRESOS --}}
    <div class="mt-6 flex flex-col items-start justify-between gap-3 rounded-2xl border border-color_principal/15 bg-color_fondo/50 p-5 md:flex-row md:items-center">
        <p class="text-sm text-gray-600">
            <span class="font-semibold text-color_tipografia">Actualización continua:</span>
            participación en congresos y jornadas de endocrinología y metabolismo.
        </p>
        <a href="{{ route('participaciones') }}"
           class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-color_principal hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
            Ver congresos
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</div>
@endsection
