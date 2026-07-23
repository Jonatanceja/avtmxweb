@php
    /**
     * @var Kirby\Cms\Page $page
     * @var Kirby\Cms\Site $site
     */
    $seoTitle = $page->seoTitle()->or($page->title())->value();
    $seoDescription = $page->seoDescription()->value();
@endphp
<x-layout :seoTitle="$seoTitle" :seoDescription="$seoDescription">
    <x-secciones.nav />

    <main class="relative flex min-h-[70vh] items-center overflow-hidden px-6 py-24 lg:px-14">
        {{-- Radial brand glows --}}
        <div class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(circle at 80% 10%, rgba(139,59,255,.30), transparent 55%), radial-gradient(circle at 10% 90%, rgba(233,78,203,.25), transparent 55%);"></div>
        {{-- Faint grid --}}
        <div class="bg-grid pointer-events-none absolute inset-0 opacity-60"></div>

        <div data-anim="hero" class="relative z-10 mx-auto max-w-2xl text-center">
            <div class="font-display text-gradient text-8xl leading-none md:text-9xl">{{ $page->codigo()->or('404') }}</div>

            <h1 class="font-display mt-6 text-3xl text-ink md:text-4xl">{{ $page->heading()->or('Te saliste del sendero') }}</h1>

            <p class="mx-auto mt-5 max-w-md text-lg leading-relaxed text-muted">{{ $page->text()->or('La página que buscas no existe o cambió de ruta. Regresa al inicio o explora nuestras experiencias.') }}</p>

            <div class="mt-9 flex flex-wrap justify-center gap-4">
                <a href="{{ url('/') }}" class="btn-brand px-8 py-4 text-base">{{ $page->primaryLabel()->or('Volver al inicio') }}</a>
                <a href="{{ url('/#experiencias') }}" class="btn-outline px-8 py-4 text-base">{{ $page->secondaryLabel()->or('Ver experiencias') }}</a>
            </div>
        </div>
    </main>

    <x-secciones.footer />
</x-layout>
