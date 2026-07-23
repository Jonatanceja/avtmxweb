@props([
    'title' => '¿Listo para tu próxima ruta?',
    'label' => 'Ver experiencias',
    'url' => null,
])

<section class="px-6 py-24 text-center lg:px-14">
    <div class="reveal mx-auto max-w-3xl">
        <h2 class="font-display mb-6 text-3xl text-ink md:text-4xl">{{ $title }}</h2>
        @if ($label && $url)
            <a href="{{ $url }}" @if (str_starts_with($url, 'http')) target="_blank" rel="noopener" @endif
                class="btn-brand px-9 py-4 text-base">{{ $label }}</a>
        @endif
    </div>
</section>
