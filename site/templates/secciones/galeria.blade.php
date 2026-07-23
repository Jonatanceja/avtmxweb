@props([
    'title' => 'Galería',
    'images' => null,   // Kirby\Cms\Files
    'cols' => 5,
    'altBase' => null,  // context for image alt text (e.g. experience name)
])

@php
    $images = $images ?? new Kirby\Cms\Files;
    $altBase = $altBase ?: $title;
    $colClass = [
        4 => 'sm:grid-cols-2 lg:grid-cols-4',
        5 => 'sm:grid-cols-3 lg:grid-cols-5',
    ][$cols] ?? 'sm:grid-cols-3 lg:grid-cols-5';
@endphp

@if ($images->isNotEmpty())
    <section class="px-6 pb-24 lg:px-14">
        <div class="mx-auto max-w-7xl">
            <h2 class="font-display reveal mb-6 text-center text-3xl text-ink">{{ $title }}</h2>
            <div data-anim="stagger" data-lightbox-group class="grid grid-cols-2 gap-3.5 {{ $colClass }}">
                @foreach ($images as $img)
                    @php $imgAlt = $img->alt()->or($altBase . ' — foto ' . $loop->iteration)->value(); @endphp
                    <button type="button"
                        class="group h-40 cursor-zoom-in overflow-hidden rounded-xl"
                        data-lightbox
                        data-src="{{ $img->thumb(['width' => 1800, 'format' => 'webp'])->url() }}"
                        data-src-jpg="{{ $img->thumb(['width' => 1800, 'format' => 'jpg'])->url() }}"
                        data-alt="{{ $imgAlt }}"
                        aria-label="Ampliar imagen: {{ $imgAlt }}">
                        <x-picture :file="$img" :width="500" :height="500" :alt="$imgAlt"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endif
