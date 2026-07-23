@php
    /**
     * @var Kirby\Cms\Page $page
     * @var Kirby\Cms\Site $site
     */
    $site = site();
    $wa = $site->whatsappUrl();
    $seoTitle = $page->seoTitle()->or($page->title())->value();
    $seoDescription = $page->seoDescription()->value();
@endphp
<x-layout :seoTitle="$seoTitle" :seoDescription="$seoDescription">
    <x-secciones.nav />

    <main>
        <x-secciones.hero
            :badge="$page->heroBadge()->or('Nosotros')->value()"
            :heading="$page->heroHeading()->or('Guías locales, rutas reales')->value()"
            :subheading="$page->heroSubheading()->value()"
            align="center"
            size="md" />

        @if ($page->historiaTitle()->isNotEmpty())
            <x-secciones.historia
                :eyebrow="$page->historiaEyebrow()->or('Nuestra historia')->value()"
                :title="$page->historiaTitle()->value()"
                :text="$page->historiaText()->value()"
                :image="$page->historiaImage()->toFile()" />
        @endif

        <x-secciones.trayectoria
            :title="$page->trayectoriaTitle()->or('La trayectoria')->value()"
            :intro="$page->trayectoriaIntro()->value()"
            :items="$page->trayectoria()->toStructure()" />

        <x-secciones.somoshoy
            :title="$page->somosHoyTitle()->or('Lo que somos hoy')->value()"
            :text="$page->somosHoyText()->value()"
            :quote="$page->somosHoyQuote()->value()"
            :stats="$page->somosHoyStats()->toStructure()" />

        <x-secciones.testimonios
            :title="$page->testimoniosTitle()->or('Voces de la tribu AVTMX')->value()"
            :items="$page->testimonios()->toStructure()" />

        <x-secciones.cta
            :title="$page->ctaTitle()->or('¿Listo para tu próxima ruta?')->value()"
            :label="$page->ctaLabel()->or('Ver experiencias')->value()"
            :url="url('/#experiencias')" />
    </main>

    <x-secciones.footer />
</x-layout>
