@php
    use App\Support\Sections;

    $id = Sections::id('rt-title', $n);
    $p = $n > 1 ? "s{$n}-" : '';
@endphp

<section @if ($d['anchor'] !== '') id="{{ $d['anchor'] }}" @endif class="bg-tone" aria-labelledby="{{ $id }}">
    <div class="sec wrap">
        <div class="grid gap-10 md:grid-cols-12 md:items-end">
            <div class="md:col-span-7">
                <h2 id="{{ $id }}" class="t-head max-w-[18ch]">
                    <span class="line"><span>{{ $d['title'] }}</span></span>
                </h2>
            </div>
            <div class="md:col-span-5">
                <p class="rt-in will-rise text-soft">{{ $d['text'] }}</p>
            </div>
        </div>

        <div class="viewer mt-12" data-viewer>
            <div class="v-tabs flex gap-2 sm:flex-wrap" role="tablist" aria-label="{{ \App\Helpers\Settings::appName() }} screens">
                @foreach ($d['screens'] as $i => $s)
                    <button {!! \App\Support\Sections::card('screens', $loop->index) !!}
                        type="button"
                        role="tab"
                        id="{{ $p }}vt-{{ $i }}"
                        aria-controls="{{ $p }}vp-{{ $i }}"
                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                        data-i="{{ $i }}"
                        class="v-tab text-soft hover:text-ink aria-selected:border-ink aria-selected:text-ink relative shrink-0 overflow-hidden rounded-[12px] border border-[var(--color-line)] bg-white px-4 py-2.5 text-[0.9375rem] font-semibold whitespace-nowrap transition-colors"
                    >
                        {{ $s['name'] }}
                    </button>
                @endforeach
            </div>
            <div class="shot mt-4">
                <div class="grid">
                    @foreach ($d['screens'] as $i => $s)
                        <x-section-picture
                            :src="$s['image']"
                            :alt="$s['alt']"
                            sizes="(min-width: 1024px) 62vw, 92vw"
                            id="{{ $p }}vp-{{ $i }}"
                            role="tabpanel"
                            aria-labelledby="{{ $p }}vt-{{ $i }}"
                            class="v-panel col-start-1 row-start-1 aspect-[16/9] w-full object-cover object-top transition-opacity duration-500 {{ $i > 0 ? 'opacity-0' : '' }}"
                        />
                    @endforeach
                </div>
            </div>
            @if ($d['action'] !== '')
                <div class="mt-8 flex sm:justify-center">
                    <a href="{{ Sections::href($d['url']) }}" class="btn rt-in will-rise">{{ $d['action'] }} {!! Sections::ARROW !!}</a>
                </div>
            @endif
        </div>
    </div>
</section>
