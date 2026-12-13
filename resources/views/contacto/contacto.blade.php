@extends('home')

@section('content')
<div class="mx-auto max-w-5xl">

    {{-- ENCABEZADO --}}
    <div class="mb-10 text-center">
        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-color_principal">Contacto</p>
        <h2 class="mb-3 text-3xl font-bold text-color_tipografia md:text-4xl">Hablemos</h2>
        <p class="mx-auto max-w-2xl text-gray-600">
            Si tenés alguna duda o querés coordinar una consulta, elegí el canal que te resulte más cómodo.
        </p>
        <div class="mt-5 flex flex-wrap justify-center gap-2 text-xs font-medium text-color_tipografia">
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Atención presencial en Barracas (CABA)</span>
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Virtual para todo el país</span>
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Atención particular · consultar prepagas</span>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">

        {{-- CANALES --}}
        <div class="grid gap-4 sm:grid-cols-2">

            {{-- MAIL (principal) --}}
            <div class="rounded-2xl bg-color_principal p-6 text-white sm:col-span-2">
                <div class="flex items-start gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/15">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">Escribime</p>
                        <h3 class="mt-1 text-xl font-semibold">Consultas y turnos</h3>
                        <p class="mt-1 text-sm text-white/80">El medio más directo para coordinar una consulta.</p>
                        <p class="mt-3 break-words text-sm font-medium sm:text-base">fbcroce.endocrino@gmail.com</p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="mailto:fbcroce.endocrino@gmail.com"
                               class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-color_principal transition hover:bg-color_fondo focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-color_principal">
                                Escribir mail
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                            <button type="button"
                                    id="copyEmail"
                                    data-email="fbcroce.endocrino@gmail.com"
                                    class="inline-flex items-center gap-2 rounded-full border border-white/40 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-color_principal">
                                Copiar dirección
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- INSTAGRAM --}}
            <a href="https://www.instagram.com/fbcroce.endocrino/"
               target="_blank" rel="noopener"
               class="group flex flex-col rounded-2xl border border-color_principal/15 bg-color_fondo/40 p-5 transition hover:border-color_principal/40 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
                <div class="mb-3 flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none" />
                        </svg>
                    </span>
                    <svg class="h-4 w-4 text-color_principal transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
                <h3 class="font-semibold text-color_tipografia">Instagram</h3>
                <p class="mt-1 text-sm font-medium text-color_principal">@fbcroce.endocrino</p>
                <p class="mt-2 text-sm text-gray-600">Contenido sobre endocrinología, osteología y salud hormonal.</p>
            </a>

            {{-- LINKEDIN --}}
            <a href="https://www.linkedin.com/in/florencia-bel%C3%A9n-croce-8315701b8/"
               target="_blank" rel="noopener"
               class="group flex flex-col rounded-2xl border border-color_principal/15 bg-color_fondo/40 p-5 transition hover:border-color_principal/40 hover:shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
                <div class="mb-3 flex items-center justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-color_principal/10 text-color_principal">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 9.5v8m0-11.5v.01M11 17.5v-4.75a2.75 2.75 0 0 1 5.5 0v4.75M11 9.5v8" />
                        </svg>
                    </span>
                    <svg class="h-4 w-4 text-color_principal transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
                <h3 class="font-semibold text-color_tipografia">LinkedIn</h3>
                <p class="mt-1 text-sm font-medium text-color_principal">Florencia Croce</p>
                <p class="mt-2 text-sm text-gray-600">Trayectoria profesional y actividad académica.</p>
            </a>
        </div>

        {{-- CONSULTORIO --}}
        <aside class="flex flex-col rounded-2xl border border-color_principal/15 bg-color_fondo/40 p-6">
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-color_principal">Consultorio</p>
            <h3 class="mt-1 text-lg font-bold text-color_tipografia">Atención presencial</h3>

            <p class="mt-4 text-sm leading-relaxed text-gray-600">
                Bolívar 1740<br>
                Planta Baja "E"<br>
                Barracas, CABA
            </p>

            <a href="https://www.google.com/maps/search/?api=1&amp;query=Bol%C3%ADvar%201740%2C%20Barracas%2C%20CABA"
               target="_blank" rel="noopener"
               class="mt-4 inline-flex w-fit items-center gap-2 rounded-full border border-color_principal/30 px-4 py-2 text-sm font-medium text-color_principal transition hover:bg-color_principal/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-color_principal focus-visible:ring-offset-2">
                Ver en Google Maps
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H18m0 0v4.5M18 6l-6.75 6.75M6.75 6.75h3.75M6.75 6.75v10.5h10.5v-3.75" />
                </svg>
            </a>

            <div class="mt-6 space-y-3 border-t border-color_principal/15 pt-4 text-sm text-gray-600">
                <p><span class="font-medium text-color_tipografia">Modalidad:</span> presencial y virtual.</p>
                <p><span class="font-medium text-color_tipografia">Cobertura:</span> atención particular, consultar prepagas.</p>
            </div>
        </aside>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const copyButton = document.getElementById('copyEmail');
        if (!copyButton) return;

        copyButton.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(copyButton.dataset.email);
                copyButton.textContent = '¡Dirección copiada!';
                setTimeout(() => {
                    copyButton.textContent = 'Copiar dirección';
                }, 2000);
            } catch (error) {
                window.location.href = 'mailto:' + copyButton.dataset.email;
            }
        });
    });
</script>
@endsection
