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
            :badge="$page->heroBadge()->value()"
            :heading="$page->heroHeading()->or('Corre. Trepa. Explora.')->value()"
            :subheading="$page->heroSubheading()->value()"
            :image="$page->heroImage()->toFile()?->webp(2200) ?? url('/images/hero-bg.webp')"
            align="left"
            size="lg"
            :primaryLabel="$page->heroPrimaryLabel()->or('Reserva por WhatsApp')->value()"
            :primaryUrl="$wa"
            :secondaryLabel="$page->heroSecondaryLabel()->or('Ver experiencias')->value()"
            :secondaryUrl="url('/#experiencias')" />

        @if ($page->introTitle()->isNotEmpty())
            <x-secciones.intro
                :eyebrow="$page->introEyebrow()->or('Quiénes somos')->value()"
                :title="$page->introTitle()->value()"
                :text="$page->introText()->value()" />
        @endif

        <x-secciones.experiencias
            :title="$page->experienciasTitle()->or('Elige tu ruta')->value()"
            :items="$page->homeExperiencias()" />

        <x-secciones.galeria
            :title="$page->galeriaTitle()->or('Galería')->value()"
            :images="$page->galeria()->toFiles()"
            :cols="5" />

        <x-secciones.testimonios
            :title="$page->testimoniosTitle()->or('Voces de la tribu AVTMX')->value()"
            :items="$page->testimonios()->toStructure()" />

        <x-secciones.distinciones
            :title="$page->distincionesTitle()->or('Distinciones')->value()"
            :items="$page->distinciones()->toStructure()" />

        <x-secciones.socios
            :title="$page->sociosTitle()->or('Socios comerciales')->value()"
            :items="$page->socios()->toStructure()" />
    </main>

    <x-secciones.footer />
</x-layout>
