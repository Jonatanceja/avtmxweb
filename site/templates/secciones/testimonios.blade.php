@props([
    'title' => 'Voces de la tribu AVTMX',
    'items' => null,   // structure field: quote, author
])

@php
    $items = $items ?? collect();
@endphp

@if (count($items))
    <section id="testimonios" class="px-6 py-24 lg:px-14"
        style="background: linear-gradient(180deg, rgba(139,59,255,.12), transparent);">
        <div class="mx-auto max-w-7xl">
            <h2 class="font-display reveal mb-9 text-center text-3xl text-ink">{{ $title }}</h2>
            <div data-anim="stagger" class="grid gap-6 md:grid-cols-3">
                @foreach ($items as $t)
                    <figure class="card p-7">
                        <blockquote class="text-[15px] leading-relaxed text-ink/80">“{{ $t->quote() }}”</blockquote>
                        <figcaption class="mt-5 text-sm font-bold uppercase text-brand">{{ $t->author() }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif
