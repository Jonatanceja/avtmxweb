@props([
    'file' => null,     // Kirby\Cms\File
    'width' => null,
    'height' => null,
    'crop' => null,     // null = auto (crop when a height is given)
    'alt' => null,
])

@if ($file)
    @php
        // Prefer an explicit alt, then the file's alt field, then the filename.
        $altText = $alt ?: $file->alt()->or($file->filename())->value();
        $isRaster = $file->type() === 'image' && $file->extension() !== 'svg';
    @endphp

    @if ($isRaster)
        @php
            $w = (int) ($width ?: $file->width());
            $h = $height !== null
                ? (int) $height
                : (int) round($w * $file->height() / max($file->width(), 1));

            $opts = ['width' => $w];
            if ($height !== null) {
                $opts['height'] = $h;
            }
            if ($crop ?? ($height !== null)) {
                $opts['crop'] = true;
            }
            $webp = $file->thumb($opts + ['format' => 'webp'])->url();
            $jpg = $file->thumb($opts + ['format' => 'jpg'])->url();
        @endphp
        <picture class="contents">
            <source srcset="{{ $webp }}" type="image/webp">
            <img src="{{ $jpg }}" alt="{{ $altText }}" width="{{ $w }}" height="{{ $h }}" decoding="async"
                {{ $attributes->merge(['loading' => 'lazy']) }}>
        </picture>
    @else
        {{-- SVG / non-raster: no <picture>, served as-is --}}
        <img src="{{ $file->url() }}" alt="{{ $altText }}" decoding="async"
            {{ $attributes->merge(['loading' => 'lazy']) }}>
    @endif
@endif
