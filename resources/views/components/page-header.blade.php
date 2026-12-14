@props(['eyebrow', 'title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'mb-10 text-center']) }}>
    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-color_principal">{{ $eyebrow }}</p>
    <h2 class="mb-2 text-3xl font-bold leading-tight text-color_tipografia md:text-4xl">{{ $title }}</h2>

    @if ($subtitle)
        <p class="mx-auto max-w-2xl font-medium text-color_principal">{{ $subtitle }}</p>
    @endif

    @if (! $slot->isEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
