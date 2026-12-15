@php
    $groups ??= config('ethaika.integrations.groups');
    $logoSize ??= 'h-12';
    $sideBySide ??= false;
@endphp

<div @class(['card int-grid overflow-hidden', 'grid md:grid-cols-2' => $sideBySide, $class ?? ''])>
    @foreach ($groups as $group)
        <div @class(['border-line border-t' => ! $loop->first, 'md:border-t-0 md:border-l' => $sideBySide && ! $loop->first])>
            <p class="text-soft px-6 pt-5 text-[0.875rem] font-medium">{{ $group['label'] }}</p>
            <ul class="grid grid-cols-3">
                @foreach ($group['logos'] as $logo)
                    @php([$logoUrl, $logoDims, $logoSet] = \App\Support\Sections::plainImage($logo['src']))
                    <li {!! isset($logo['i']) ? \App\Support\Sections::card('logos', $logo['i']) : '' !!} class="logo will-rise group flex flex-col items-center justify-start gap-3 px-3 pt-4 pb-6 text-center">
                        <img
                            src="{{ $logoUrl }}"
                            @if ($logoSet) srcset="{{ $logoSet }}" sizes="96px" @endif
                            alt=""
                            {!! $logoDims !!}
                            loading="lazy"
                            decoding="async"
                            @class([$logoSize . ' object-contain transition-transform duration-500 ease-[cubic-bezier(.2,.8,.2,1)] group-hover:-translate-y-1 group-hover:scale-105 w-auto max-w-full shrink-0', 'aspect-square object-cover object-left' => $logo['crop'], 'invert' => $logo['invert']])
                        />
                        <span class="font-semibold">{{ $logo['name'] }}</span>
                    </li>
                @endforeach

                @isset($group['more'])
                    <li class="logo will-rise flex flex-col items-center justify-start gap-3 px-3 pt-4 pb-6 text-center">
                        <span
                            class="bg-accent-tint text-accent-ink grid size-12 place-items-center rounded-full text-[1.5rem] leading-none font-semibold"
                            aria-hidden="true"
                        >
                            +
                        </span>
                        <span class="text-[0.9375rem] font-semibold">{{ $group['more'] }}</span>
                    </li>
                @endisset
            </ul>
        </div>
    @endforeach
</div>
