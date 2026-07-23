@props([
    'incluye' => '',
    'recorrido' => '',
    'ficha' => null,   // structure field: label, value
    'waUrl' => null,
])

@php
    $ficha = $ficha ?? collect();
@endphp

<section class="px-6 py-20 lg:px-14">
    <div class="mx-auto grid max-w-5xl items-start gap-12 lg:grid-cols-[1.3fr_1fr]">
        <div class="reveal">
            @if ($incluye)
                <h2 class="font-display mb-4 text-2xl text-ink">Qué incluye</h2>
                <div class="prose-invert whitespace-pre-line text-[15.5px] leading-relaxed text-muted">{{ $incluye }}</div>
            @endif
            @if ($recorrido)
                <h2 class="font-display mb-4 mt-9 text-xl text-ink">Recorrido</h2>
                <div class="whitespace-pre-line text-[15.5px] leading-relaxed text-muted">{{ $recorrido }}</div>
            @endif
        </div>

        @if (count($ficha) || $waUrl)
            <aside class="card reveal p-7">
                <div class="font-display mb-5 text-base text-brand">Ficha técnica</div>
                @if (count($ficha))
                    <dl class="flex flex-col gap-4">
                        @foreach ($ficha as $f)
                            <div class="flex justify-between gap-3 border-b border-line pb-3.5 text-sm">
                                <dt class="font-semibold text-muted">{{ $f->label() }}</dt>
                                <dd class="text-right font-bold text-ink">{{ $f->value() }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
                @if ($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-brand mt-6 w-full py-4 text-center text-[15px]">Reservar por WhatsApp</a>
                @endif
            </aside>
        @endif
    </div>
</section>
