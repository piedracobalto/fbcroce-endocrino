@extends('home')

@section('content')
<div class="mx-auto max-w-5xl">

    {{-- ENCABEZADO --}}
    <x-page-header
        eyebrow="Contacto"
        title="Hablemos"
        subtitle="Si tenés alguna duda o querés coordinar una consulta, elegí el canal que te resulte más cómodo."
    >
        <div class="flex flex-wrap justify-center gap-2 text-xs font-medium text-color_tipografia">
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Atención presencial en Barracas (CABA)</span>
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Virtual para todo el país</span>
            <span class="rounded-full border border-color_principal/20 bg-color_fondo/60 px-3 py-1">Atención particular · consultar prepagas</span>
        </div>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">

        <div class="flex flex-col gap-4">

            {{-- CANALES PRINCIPALES --}}
            <div class="grid gap-4 sm:grid-cols-2">

                {{-- WHATSAPP --}}
                <div class="flex flex-col rounded-2xl bg-color_principal p-5 text-white">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.297-.497.1-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z" />
                            </svg>
                        </span>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">WhatsApp</p>
                    </div>

                    <h3 class="mt-3 text-lg font-semibold">Turnos y consultas</h3>
                    <p class="mt-1 text-sm text-white/80">La vía más rápida para coordinar una consulta.</p>
                    <p class="mt-3 text-base font-semibold tracking-wide">+54 9 11 3381-5956</p>

                    <div class="mt-auto space-y-2 pt-5">
                        <a href="https://wa.me/5491133815956?text=Hola%2C%20quisiera%20coordinar%20una%20consulta."
                           target="_blank" rel="noopener"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-white px-4 py-2.5 text-sm font-semibold text-color_principal transition hover:bg-color_fondo focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-color_principal">
                            Abrir WhatsApp
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <button type="button"
                                data-copy="+5491133815956"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-white/40 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-color_principal">
                            Copiar número
                        </button>
                    </div>
                </div>

                {{-- EMAIL --}}
                <div class="flex flex-col rounded-2xl bg-color_principal p-5 text-white">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </span>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/70">Email</p>
                    </div>

                    <h3 class="mt-3 text-lg font-semibold">Consultas y turnos</h3>
                    <p class="mt-1 text-sm text-white/80">Para consultas con más detalle o documentación.</p>
                    <p class="mt-3 break-words text-sm font-semibold sm:text-[15px]">fbcroce.endocrino@gmail.com</p>

                    <div class="mt-auto space-y-2 pt-5">
                        <a href="mailto:fbcroce.endocrino@gmail.com"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-white px-4 py-2.5 text-sm font-semibold text-color_principal transition hover:bg-color_fondo focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-color_principal">
                            Escribir mail
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <button type="button"
                                data-copy="fbcroce.endocrino@gmail.com"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-white/40 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-color_principal">
                            Copiar dirección
                        </button>
                    </div>
                </div>
            </div>

            {{-- REDES --}}
            <div class="grid gap-4 sm:grid-cols-2">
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

            <div class="mx-auto mt-4 h-40 w-40 overflow-hidden rounded-xl border border-color_principal/15">
                <iframe
                    title="Ubicación del consultorio en Google Maps"
                    src="https://www.google.com/maps?q=Bol%C3%ADvar%201740%2C%20Barracas%2C%20CABA&amp;output=embed"
                    class="h-full w-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>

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

<script nonce="{{ $cspNonce }}">
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-copy]').forEach((button) => {
            const label = button.textContent.trim();

            button.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(button.dataset.copy);
                    button.textContent = '¡Copiado!';
                    setTimeout(() => {
                        button.textContent = label;
                    }, 2000);
                } catch (error) {
                    if (button.dataset.copy.includes('@')) {
                        window.location.href = 'mailto:' + button.dataset.copy;
                    }
                }
            });
        });
    });
</script>
@endsection
