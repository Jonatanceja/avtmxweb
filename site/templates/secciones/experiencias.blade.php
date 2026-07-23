@props([
    'title' => 'Elige tu ruta',
    'items' => null,   // Kirby\Cms\Pages collection of experiences
])

@php
    $items = $items ?? new Kirby\Cms\Pages;
@endphp

<section id="experiencias" class="px-6 py-24 lg:px-14">
    <div class="mx-auto max-w-7xl">
        <h2 class="font-display reveal mb-11 text-center text-4xl text-ink md:text-5xl">{{ $title }}</h2>

        <div data-anim="stagger" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $exp)
                @php
                    $cover = $exp->cover()->toFile() ?? $exp->images()->first();
                    $n = str_pad($loop->iteration, 2, '0', STR_PAD_LEFT);
                @endphp
                <a href="{{ $exp->url() }}"
                    class="card group block overflow-hidden transition-transform duration-300 hover:-translate-y-1">
                    <div class="relative h-48 overflow-hidden">
                        @if ($cover)
                            <x-picture :file="$cover" :width="800" :height="480" :alt="$exp->title()->value()"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                        @else
                            <div class="bg-brand-gradient h-full w-full opacity-80"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <span class="font-display absolute bottom-3 left-4 text-sm text-brand">{{ $n }}</span>
                    </div>
                    <div class="p-6">
                        <h3 class="font-display text-xl text-ink">{{ $exp->title() }}</h3>
                        @if ($exp->actividad()->isNotEmpty())
                            <div class="mt-1 text-xs font-bold uppercase tracking-wide text-brand-2">{{ $exp->actividad() }}</div>
                        @endif
                        <p class="mt-2.5 text-sm leading-relaxed text-muted">{{ $exp->resumen()->or($exp->intro()->excerpt(120)) }}</p>
                        <span class="mt-3.5 inline-block text-sm font-bold text-brand">Ver detalles →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
