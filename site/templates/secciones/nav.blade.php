@php
    /** @var Kirby\Cms\Site $site */
    $site = site();
    $wa = $site->whatsappUrl();
    $logo = $site->logo()->toFile()?->webp(240) ?? url('/images/logo.webp');
    $experiencias = page('experiencias')?->children()->listed() ?? new Kirby\Cms\Pages;

    // Theme icons — only the one matching the active preference is shown (CSS).
    $themeIcons = <<<'HTML'
        <svg class="theme-ico theme-ico-system h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
        <svg class="theme-ico theme-ico-light h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="theme-ico theme-ico-dark h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        HTML;
@endphp
<header class="sticky top-0 z-50 border-b border-line bg-bg/85 backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-14" aria-label="Navegación principal">
        {{-- Logo (image is decorative — the adjacent text names the link) --}}
        <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="{{ $site->title() }} — Inicio">
            <img src="{{ $logo }}" alt="" width="48" height="48" class="h-12 w-12 object-contain">
            <span class="font-display text-gradient text-2xl tracking-wide">{{ $site->title() }}</span>
        </a>

        {{-- Desktop menu --}}
        <div class="hidden items-center gap-9 text-sm font-semibold text-muted md:flex">
            <a href="{{ url('/') }}" class="transition-colors hover:text-brand">Inicio</a>
            <div class="group relative">
                <a href="{{ url('/#experiencias') }}" class="transition-colors hover:text-brand">Experiencias</a>
                @if ($experiencias->isNotEmpty())
                    <div
                        class="invisible absolute -left-4 top-6 z-20 min-w-60 rounded-xl border border-line bg-dropdown p-2 opacity-0 shadow-2xl transition-all duration-200 group-hover:visible group-hover:opacity-100">
                        @foreach ($experiencias as $exp)
                            <a href="{{ $exp->url() }}"
                                class="block rounded-lg px-3 py-2.5 text-sm font-semibold text-ink/85 transition-colors hover:bg-brand/10 hover:text-brand">{{ $exp->title() }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
            <a href="{{ url('/nosotros') }}" class="transition-colors hover:text-brand">Nosotros</a>

            {{-- Theme toggle (claro / oscuro / sistema) --}}
            <button type="button" data-theme-toggle aria-label="Cambiar tema"
                class="grid h-9 w-9 place-items-center rounded-full border border-line text-ink transition-colors hover:border-brand">
                {!! $themeIcons !!}
            </button>

            @if ($wa)
                <a href="{{ $wa }}" target="_blank" rel="noopener"
                    class="bg-brand-gradient rounded-lg px-5 py-3 font-bold text-white">WhatsApp</a>
            @endif
        </div>

        {{-- Mobile: theme + whatsapp --}}
        <div class="flex items-center gap-3 md:hidden">
            <button type="button" data-theme-toggle aria-label="Cambiar tema"
                class="grid h-9 w-9 place-items-center rounded-full border border-line text-ink">
                {!! $themeIcons !!}
            </button>
            @if ($wa)
                <a href="{{ $wa }}" target="_blank" rel="noopener"
                    class="bg-brand-gradient rounded-lg px-4 py-2 text-sm font-bold text-white">WhatsApp</a>
            @endif
        </div>
    </nav>
</header>
