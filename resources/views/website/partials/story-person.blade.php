@php
    $size = $large ? 'size-14' : 'size-11';
    $initials = collect(preg_split('/\s+/', trim($story->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
@endphp

<div class="flex items-center gap-4">
    @if ($story->photo_url)
        <img
            src="{{ $story->photo_url }}"
            alt=""
            width="56"
            height="56"
            loading="lazy"
            decoding="async"
            class="{{ $size }} shrink-0 rounded-full object-cover"
        />
    @else
        <span class="{{ $size }} bg-accent grid shrink-0 place-items-center rounded-full font-semibold text-white" aria-hidden="true">
            {{ $initials }}
        </span>
    @endif
    <div class="min-w-0">
        <p class="font-semibold tracking-[-0.01em]">{{ $story->name }}</p>
        @if ($story->by_line)
            <p class="text-soft text-[0.875rem]">{{ $story->by_line }}</p>
        @endif
    </div>
</div>
@if ($story->rating)
    <p class="text-accent mt-4 flex gap-0.5" role="img" aria-label="Rated {{ $story->rating }} out of 5">
        @for ($i = 1; $i <= 5; $i++)
            <span @class(['opacity-25' => $i > $story->rating])>{!! $star !!}</span>
        @endfor
    </p>
@endif
