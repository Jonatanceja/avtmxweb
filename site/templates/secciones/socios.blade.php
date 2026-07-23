@props([
    'title' => 'Socios comerciales',
    'items' => null,   // structure field: name, logo (file), url
])

@php
    $items = $items ?? collect();
    // Only entries that actually have a logo are shown.
    $items = collect($items)->filter(fn ($s) => $s->logo()->toFile() !== null);
@endphp

@if ($items->count())
    <section class="border-t border-line px-6 py-20 lg:px-14">
        <div class="mx-auto max-w-7xl">
            <h2 class="font-display reveal mb-10 text-center text-2xl text-ink">{{ $title }}</h2>
            <div data-anim="stagger" class="flex flex-wrap items-center justify-center gap-x-12 gap-y-8">
                @foreach ($items as $s)
                    @php
                        $logo = $s->logo()->toFile();
                        $href = $s->url()->isNotEmpty() ? $s->url()->value() : null;
                        $name = $s->name()->value();
                    @endphp
                    @if ($href)
                        <a href="{{ $href }}" target="_blank" rel="noopener" title="{{ $name }}"
                            class="block opacity-70 grayscale transition duration-300 hover:opacity-100 hover:grayscale-0">
                            <x-picture :file="$logo" :width="360" :alt="$name"
                                class="h-12 w-auto max-w-[170px] object-contain sm:h-14" />
                        </a>
                    @else
                        <span class="block opacity-70 grayscale">
                            <x-picture :file="$logo" :width="360" :alt="$name"
                                class="h-12 w-auto max-w-[170px] object-contain sm:h-14" />
                        </span>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endif
