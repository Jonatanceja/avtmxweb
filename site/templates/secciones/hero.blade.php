@props([
    'badge' => null,
    'heading' => '',
    'subheading' => null,
    'image' => null,
    'align' => 'left',      // left | center
    'size' => 'lg',         // lg (home) | md (about/experiencia)
    'primaryLabel' => null,
    'primaryUrl' => null,
    'secondaryLabel' => null,
    'secondaryUrl' => null,
    'accentHeading' => true, // gradient headline vs solid white
])

@php
    $alignClasses = $align === 'center' ? 'mx-auto text-center items-center' : '';
    $maxW = $align === 'center' ? 'max-w-3xl' : 'max-w-2xl';
    $pad = $size === 'lg' ? 'py-32 lg:py-40 min-h-[640px]' : 'py-24 lg:py-28 min-h-[440px]';
    $headingSize = $size === 'lg' ? 'text-5xl md:text-7xl lg:text-8xl' : 'text-4xl md:text-5xl lg:text-6xl';
@endphp

<section
    class="relative overflow-hidden {{ $pad }}"
    @if ($image)
        style="background-image: linear-gradient(90deg, rgba(13,5,18,.85), rgba(13,5,18,.25)), url('{{ $image }}'); background-size: cover; background-position: center;"
    @endif>

    {{-- Radial brand glows (visible mainly in dark) --}}
    <div class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(circle at 80% 10%, rgba(139,59,255,.30), transparent 55%), radial-gradient(circle at 10% 90%, rgba(233,78,203,.25), transparent 55%);"></div>
    {{-- Faint grid --}}
    <div class="bg-grid pointer-events-none absolute inset-0 opacity-60"></div>

    <div data-anim="hero"
        class="relative z-10 mx-auto flex w-full max-w-7xl flex-col px-6 lg:px-14 {{ $alignClasses }}">
        <div class="{{ $maxW }} {{ $align === 'center' ? 'mx-auto' : '' }}">
            @if ($badge)
                <span class="mb-7 inline-block rounded-full border border-brand/50 px-4 py-2 text-xs font-bold uppercase tracking-[2px] text-brand">{{ $badge }}</span>
            @endif

            @php
                $headingColor = ! $accentHeading
                    ? ($image ? 'text-white' : 'text-ink')
                    : ($image ? 'text-gradient-hero-light' : 'text-gradient-hero');
            @endphp
            <h1 class="font-display {{ $headingSize }} leading-[0.95] {{ $headingColor }}">{!! nl2br(e($heading)) !!}</h1>

            @if ($subheading)
                <p class="mt-7 max-w-xl text-lg leading-relaxed {{ $align === 'center' ? 'mx-auto' : '' }} {{ $image ? 'text-white/70' : 'text-muted' }}">{{ $subheading }}</p>
            @endif

            @if ($primaryLabel || $secondaryLabel)
                <div class="mt-10 flex flex-wrap gap-4 {{ $align === 'center' ? 'justify-center' : '' }}">
                    @if ($primaryLabel && $primaryUrl)
                        <a href="{{ $primaryUrl }}" @if (str_starts_with($primaryUrl, 'http')) target="_blank" rel="noopener" @endif
                            class="btn-brand px-8 py-4 text-base">{{ $primaryLabel }}</a>
                    @endif
                    @if ($secondaryLabel && $secondaryUrl)
                        <a href="{{ $secondaryUrl }}"
                            class="btn-outline px-8 py-4 text-base {{ $image ? 'text-white' : '' }}">{{ $secondaryLabel }}</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
