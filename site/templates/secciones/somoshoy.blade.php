@props([
    'title' => 'Lo que somos hoy',
    'text' => '',
    'quote' => null,
    'stats' => null,   // structure field: value, label
])

@php
    $stats = $stats ?? collect();
@endphp

<section class="px-6 py-24 lg:px-14" style="background: linear-gradient(180deg, rgba(139,59,255,.10), transparent);">
    <div class="mx-auto max-w-4xl text-center">
        <h2 class="font-display reveal text-3xl text-ink md:text-4xl">{{ $title }}</h2>

        @if (count($stats))
            <div data-anim="stagger" class="mt-10 flex flex-wrap justify-center gap-x-14 gap-y-8">
                @foreach ($stats as $s)
                    <div class="text-center">
                        <div class="font-display text-gradient text-5xl md:text-6xl">{{ $s->value() }}</div>
                        <div class="mt-2 text-sm font-semibold uppercase tracking-wide text-muted">{{ $s->label() }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($text)
            <p class="reveal mx-auto mt-10 max-w-2xl text-lg leading-relaxed text-muted">{{ $text }}</p>
        @endif

        @if ($quote)
            <blockquote class="reveal mx-auto mt-12 max-w-2xl">
                <p class="font-display text-2xl leading-snug text-ink md:text-3xl">“{{ $quote }}”</p>
            </blockquote>
        @endif
    </div>
</section>
