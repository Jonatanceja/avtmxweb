@php
    /**
     * @var Kirby\Cms\Page $page
     * @var Kirby\Cms\Site $site
     */
    $site = site();
    $wa = $site->whatsappUrl('Hola, me interesa la experiencia "' . $page->title() . '"');
    $heroImage = $page->heroImage()->toFile() ?? $page->cover()->toFile();
    $seoTitle = $page->seoTitle()->or($page->title())->value();
    $seoDescription = $page->seoDescription()->or($page->intro()->excerpt(160))->value();
@endphp
<x-layout :seoTitle="$seoTitle" :seoDescription="$seoDescription" ogType="article">
    <x-secciones.nav />

    <main>
        <x-secciones.hero
            :badge="$page->actividad()->value()"
            :heading="$page->title()->value()"
            :subheading="$page->subtitulo()->value()"
            :image="$heroImage?->webp(2200)"
            align="left"
            size="md"
            :accentHeading="false" />

        @if ($page->intro()->isNotEmpty())
            <section class="px-6 pt-20 lg:px-14">
                <div class="reveal mx-auto max-w-3xl whitespace-pre-line text-[16.5px] leading-loose text-muted">{{ $page->intro() }}</div>
            </section>
        @endif

        <x-secciones.ficha
            :incluye="$page->incluye()->value()"
            :recorrido="$page->recorrido()->value()"
            :ficha="$page->ficha()->toStructure()"
            :waUrl="$wa" />

        <x-secciones.galeria :images="$page->galeria()->toFiles()" :cols="4" :altBase="$page->title()->value()" />
    </main>

    <x-secciones.footer />
</x-layout>
