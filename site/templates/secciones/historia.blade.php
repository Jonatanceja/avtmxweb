@props([
    'eyebrow' => 'Nuestra historia',
    'title' => '',
    'text' => '',
    'image' => null,   // Kirby\Cms\File
])

<section class="px-6 pt-20 pb-20 lg:px-14">
    <div class="mx-auto grid max-w-6xl items-center gap-14 md:grid-cols-2">
        <div class="reveal h-[360px] overflow-hidden rounded-2xl">
            @if ($image)
                <x-picture :file="$image" :width="1000" :height="720" :alt="$title" class="h-full w-full object-cover" />
            @else
                <div class="bg-brand-gradient h-full w-full opacity-80"></div>
            @endif
        </div>
        <div class="reveal">
            @if ($eyebrow)
                <div class="mb-4 text-xs font-bold uppercase tracking-[2px] text-brand">{{ $eyebrow }}</div>
            @endif
            <h2 class="font-display mb-5 text-3xl leading-tight text-ink">{{ $title }}</h2>
            <p class="text-[15.5px] leading-relaxed text-muted">{{ $text }}</p>
        </div>
    </div>
</section>
