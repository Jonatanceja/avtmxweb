@props([
    'title' => 'Distinciones',
    'items' => null,   // structure field: name, description, logo (file)
])

@php
    $items = $items ?? collect();
@endphp

@if (count($items))
    <section class="border-t border-line px-6 py-20 lg:px-14">
        <div class="mx-auto max-w-7xl">
            <h2 class="font-display reveal mb-10 text-center text-2xl text-ink">{{ $title }}</h2>
            <div data-anim="stagger" class="flex flex-wrap justify-center gap-x-8 gap-y-10">
                @foreach ($items as $d)
                    @php $logo = $d->logo()->toFile(); @endphp
                    <div class="flex basis-[42%] flex-col items-center gap-3 text-center lg:basis-[30%]">
                        @if ($logo)
                            <x-picture :file="$logo" :width="400" :alt="$d->name()->value()"
                                class="h-24 w-auto max-w-full object-contain sm:h-28" />
                        @else
                            <div class="bg-brand-gradient grid h-24 w-24 place-items-center rounded-full text-3xl font-black text-white sm:h-28 sm:w-28" aria-hidden="true">★</div>
                        @endif
                        <div class="text-sm font-extrabold text-ink">{{ $d->name() }}</div>
                        <div class="text-[13px] leading-snug text-muted">{{ $d->description() }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
