@php
    $id = \App\Support\Sections::id('vision-title', $n);
@endphp

<section class="sec wrap" aria-labelledby="{{ $id }}">
    <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-6">
            <h2 id="{{ $id }}" class="t-head">
                <span class="line"><span>{{ $d['title'] }}</span></span>
            </h2>
            <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="tile card will-rise p-6">
                    <dt class="text-soft text-[0.875rem] font-semibold">{{ $d['today_label'] }}</dt>
                    <dd class="mt-2 text-[1.25rem] font-semibold tracking-[-0.02em]">{{ $d['today'] }}</dd>
                </div>
                <div class="tile panel will-rise bg-accent rounded-[var(--radius)] p-6 text-white">
                    <dt class="text-[0.875rem] font-semibold text-white/80">{{ $d['tomorrow_label'] }}</dt>
                    <dd class="mt-2 text-[1.25rem] font-semibold tracking-[-0.02em]">{{ $d['tomorrow'] }}</dd>
                </div>
            </dl>
        </div>
        <div class="lg:col-span-6">
            @if ($d['quote'] !== '')
                <blockquote class="will-rise text-[clamp(1.1875rem,2.2vw,1.875rem)] leading-snug font-semibold tracking-[-0.02em]">
                    “{{ $d['quote'] }}”
                </blockquote>
            @endif
            <ol class="mt-8 grid gap-3 sm:grid-cols-3">
                @foreach ($d['steps'] as $step)
                    <li {!! \App\Support\Sections::card('steps', $loop->index) !!} class="tile card will-rise p-5">
                        <span class="block font-semibold">{{ $step['name'] }}</span>
                        <span class="text-soft text-[0.9375rem]">{{ $step['text'] }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
