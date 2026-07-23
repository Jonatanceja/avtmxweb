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

    <main>
        <x-secciones.hero
            :badge="$page->heroBadge()->or('Experiencias')->value()"
            :heading="$page->heroHeading()->or($page->title())->value()"
            :subheading="$page->heroSubheading()->value()"
            align="center"
            size="md" />

        <x-secciones.experiencias
            :title="$page->listadoTitle()->or('Elige tu ruta')->value()"
            :items="$page->children()->listed()" />
    </main>

    <x-secciones.footer />
</x-layout>
