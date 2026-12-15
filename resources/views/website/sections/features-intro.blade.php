@php
    use App\Support\Sections;

    $id = Sections::id('int-title', $n);
@endphp

<section class="wrap pb-[var(--sec-gap)]" aria-labelledby="{{ $id }}">
    @if ($d['note'] !== '')
        <p class="will-rise max-w-[60ch] text-[clamp(1.125rem,2vw,1.625rem)] leading-snug font-semibold tracking-[-0.02em] sm:mx-auto sm:text-center">
            {{ $d['note'] }}
        </p>
    @endif
    <h2 id="{{ $id }}" class="sr-only">{{ $d['label'] }}</h2>
    @if ($d['groups'])
        @include('website.partials.integration-groups', ['class' => 'mt-12', 'logoSize' => 'h-10', 'sideBySide' => true, 'groups' => Sections::logoGroups($d)])
    @endif
    @if ($d['stats'])
        <dl class="mt-4 grid gap-4 sm:grid-cols-3">
            @foreach ($d['stats'] as $s)
                <div {!! \App\Support\Sections::card('stats', $loop->index) !!} class="stat card will-rise flex items-baseline gap-4 p-6">
                    <dd class="flex items-baseline text-[clamp(2rem,4vw,3.5rem)] leading-none font-semibold tracking-[-0.045em] tabular-nums">
                        @if (ctype_digit($s['value']))
                            <span class="count" data-to="{{ $s['value'] }}">{{ $s['value'] }}</span>
                        @else
                            <span>{{ $s['value'] }}</span>
                        @endif
                        <span class="text-accent">{{ $s['suffix'] }}</span>
                    </dd>
                    <dt class="text-soft leading-snug">{{ $s['label'] }}</dt>
                </div>
            @endforeach
        </dl>
    @endif
</section>
