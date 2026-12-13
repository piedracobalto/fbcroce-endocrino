@extends('home')

@php
    $data = require resource_path('data/participaciones.php');
    $asistencia = collect($data['asistencia'])->sortByDesc('year')->groupBy('year');
@endphp

@section('content')
<div class="mx-auto max-w-5xl">

    <div class="mb-8 text-center">
        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-color_principal">Actividad científica</p>
        <h2 class="mb-2 text-3xl font-bold text-color_tipografia md:text-4xl">Participaciones en congresos</h2>
        <p class="mx-auto max-w-2xl font-medium text-color_principal">
            Presencia científica en congresos y jornadas de endocrinología y metabolismo
        </p>
    </div>

    <div class="mb-8 flex justify-center">
        <div class="w-full max-w-lg overflow-hidden rounded-2xl">
            <img
                src="{{ asset('img/congreso-osteo.webp') }}"
                alt="FBC Endocrino en el congreso de osteología"
                class="block h-auto w-full"
            >
        </div>
    </div>

    <p class="mx-auto mb-10 max-w-3xl text-justify text-gray-600">
        La actualización continua forma parte de mi práctica profesional. A lo largo de los años
        participo en congresos, jornadas y cursos nacionales e internacionales, tanto como asistente
        como presentando trabajos y ponencias.
    </p>

    <section id="asistencia" class="scroll-mt-28">
        <div class="mb-5 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 7.5h-9m9 4.5h-9m4.5 4.5h-4.5M6 3.75h12A2.25 2.25 0 0 1 20.25 6v12A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V6A2.25 2.25 0 0 1 6 3.75Z" />
                </svg>
            </span>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-color_principal">Formación continua</p>
                <h3 class="text-xl font-bold text-color_tipografia md:text-2xl">Asistencia a congresos y jornadas</h3>
            </div>
        </div>

        @foreach ($asistencia as $year => $items)
            <div class="mb-8">
                <h4 class="mb-4 flex items-baseline gap-2 border-b border-color_principal/20 pb-1 text-lg font-semibold text-color_principal">
                    {{ $year }}
                    <span class="text-xs font-normal text-gray-500">{{ $items->count() }} {{ $items->count() === 1 ? 'participación' : 'participaciones' }}</span>
                </h4>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($items as $item)
                        <article class="rounded-xl border border-color_principal/10 bg-color_fondo/30 p-4">
                            <h5 class="text-sm font-semibold leading-snug text-color_tipografia">{{ $item['name'] }}</h5>
                            <p class="mt-1 text-xs text-gray-600">{{ $item['org'] }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <span class="text-xs text-gray-500">
                                    {{ $item['date'] }}@if (!empty($item['place'])) · {{ $item['place'] }}@endif
                                </span>
                                @if (!empty($item['role']) && $item['role'] !== 'Asistente')
                                    <span class="rounded-full bg-color_principal px-2.5 py-0.5 text-[11px] font-semibold text-white">{{ $item['role'] }}</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
</div>
@endsection
