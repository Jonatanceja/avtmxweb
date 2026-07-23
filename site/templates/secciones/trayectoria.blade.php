@props([
    'title' => 'La trayectoria',
    'intro' => null,
    'items' => null,   // structure field: title, description, icon
])

@php
    $items = $items ?? collect();

    // Icon set — keys must match the blueprint `icon` select options.
    // Stroke icons (Lucide) that inherit the brand color via currentColor.
    $icons = [
        'mountain' => '<path d="m8 3 4 8 5-5 5 14H2Z"/>',
        'route' => '<circle cx="6" cy="19" r="3"/><path d="M9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15"/><circle cx="18" cy="5" r="3"/>',
        'waves' => '<path d="M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 18c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>',
        'leaf' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6"/>',
        'compass' => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
        'zap' => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>',
        'flag' => '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><path d="M4 22v-7"/>',
        'star' => '<path d="M11.5 2.6a.6.6 0 0 1 1 0l2.6 5.3 5.8.8a.6.6 0 0 1 .3 1l-4.2 4.1 1 5.8a.6.6 0 0 1-.9.6l-5.2-2.7-5.2 2.7a.6.6 0 0 1-.9-.6l1-5.8L2.8 9.7a.6.6 0 0 1 .3-1l5.8-.8z"/>',
        'tent' => '<path d="M3.5 21 14 3"/><path d="M20.5 21 10 3"/><path d="M15.5 21 12 15l-3.5 6"/><path d="M2 21h20"/>',
        'binoculars' => '<path d="M10 10h4"/><circle cx="6" cy="15" r="4"/><circle cx="18" cy="15" r="4"/><path d="M6 11V6a2 2 0 0 1 2-2h1M18 11V6a2 2 0 0 0-2-2h-1"/>',
    ];
@endphp

@if (count($items))
    <section class="px-6 py-20 lg:px-14">
        <div class="mx-auto max-w-7xl">
            <div class="reveal mx-auto mb-12 max-w-2xl text-center">
                <h2 class="font-display text-3xl text-ink md:text-4xl">{{ $title }}</h2>
                @if ($intro)
                    <p class="mt-5 text-lg leading-relaxed text-muted">{{ $intro }}</p>
                @endif
            </div>

            <div data-anim="stagger" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($items as $t)
                    @php $svg = $icons[$t->icon()->or('mountain')->value()] ?? $icons['mountain']; @endphp
                    <div class="card flex flex-col p-7">
                        <div class="mb-5 grid h-12 w-12 place-items-center rounded-xl bg-brand/10 text-brand">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6" aria-hidden="true">{!! $svg !!}</svg>
                        </div>
                        <h3 class="font-display mb-3 text-xl text-brand">{{ $t->title() }}</h3>
                        <p class="text-[14.5px] leading-relaxed text-muted">{{ $t->description() }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
