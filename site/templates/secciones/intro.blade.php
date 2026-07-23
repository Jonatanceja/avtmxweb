@props([
    'eyebrow' => 'Quiénes somos',
    'title' => '',
    'text' => '',
])

<section class="px-6 pt-24 lg:px-14">
    <div class="reveal mx-auto max-w-3xl text-center">
        @if ($eyebrow)
            <div class="mb-4 text-xs font-bold uppercase tracking-[2px] text-brand">{{ $eyebrow }}</div>
        @endif
        <h2 class="font-display mb-5 text-3xl leading-tight text-ink md:text-4xl">{{ $title }}</h2>
        <p class="text-lg leading-relaxed text-muted">{{ $text }}</p>
    </div>
</section>
