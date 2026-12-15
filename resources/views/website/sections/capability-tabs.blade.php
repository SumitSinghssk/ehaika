@php
    use App\Support\Sections;

    $id = Sections::id('enter-title', $n);
    $p = $n > 1 ? "s{$n}-" : '';
@endphp

<section @if ($d['anchor'] !== '') id="{{ $d['anchor'] }}" @endif class="sec wrap" aria-labelledby="{{ $id }}">
    <div class="max-w-[860px] sm:mx-auto sm:text-center">
        <h2 id="{{ $id }}" class="t-head">
            <span class="line"><span>{{ $d['title'] }}</span></span>
        </h2>
        <p class="will-rise text-soft t-lead mt-5">{{ $d['text'] }}</p>
    </div>
    <div class="viewer mt-12" data-viewer>
        <div class="v-tabs flex gap-2 sm:flex-wrap sm:justify-center" role="tablist" aria-label="{{ \App\Helpers\Settings::appName() }} capabilities">
            @foreach ($d['tabs'] as $i => $t)
                <button {!! \App\Support\Sections::card('tabs', $loop->index) !!}
                    type="button"
                    role="tab"
                    id="{{ $p }}vt-{{ $i }}"
                    aria-controls="{{ $p }}vp-{{ $i }}"
                    aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                    data-i="{{ $i }}"
                    class="v-tab text-soft hover:text-ink aria-selected:border-ink aria-selected:text-ink relative shrink-0 overflow-hidden rounded-[12px] border border-[var(--color-line)] bg-white px-4 py-2.5 text-[0.9375rem] font-semibold whitespace-nowrap transition-colors"
                >
                    {{ $t['name'] }}
                </button>
            @endforeach
        </div>
        <div class="mt-6 grid">
            @foreach ($d['tabs'] as $i => $t)
                <div
                    id="{{ $p }}vp-{{ $i }}"
                    role="tabpanel"
                    aria-labelledby="{{ $p }}vt-{{ $i }}"
                    @if ($i) inert @endif
                    @class(['v-panel col-start-1 row-start-1 grid gap-8 transition-opacity duration-500 lg:grid-cols-12 lg:items-center', 'pointer-events-none opacity-0' => $i > 0])
                >
                    <div class="lg:col-span-4">
                        <h3 class="text-[1.625rem] leading-tight font-semibold tracking-[-0.025em]">{{ $t['title'] }}</h3>
                        <p class="text-soft mt-3">{{ $t['text'] }}</p>
                        <ul class="mt-6 grid gap-3">
                            @foreach ($t['points'] as $pt)
                                <li class="flex items-start gap-2.5">
                                    <span class="text-accent mt-[3px]">{!! Sections::CHECK !!}</span>
                                    <span>{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @if ($t['image'] !== '')
                        <figure class="shot lg:col-span-8">
                            <x-section-picture :src="$t['image']" :alt="\App\Helpers\Settings::appName() . ' ' . $t['title']" sizes="(min-width: 1024px) 64vw, 92vw" />
                        </figure>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @if ($d['after'] !== '')
        <p class="will-rise mt-12 text-[clamp(1.1875rem,2.4vw,2rem)] font-semibold tracking-[-0.025em] sm:text-center">{{ $d['after'] }}</p>
    @endif
</section>
