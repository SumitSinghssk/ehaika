@php
    use App\Support\Sections;

    $id = Sections::id('int-title', $n);
@endphp

<section
    @if ($d['anchor'] !== '') id="{{ $d['anchor'] }}" @endif
    class="sec wrap grid gap-12 md:grid-cols-12 md:items-center"
    aria-labelledby="{{ $id }}"
>
    <div class="md:col-span-6">
        <h2 id="{{ $id }}" class="t-head">
            <span class="line"><span>{{ $d['title'] }}</span></span>
        </h2>
        @foreach ($d['text'] as $p)
            <p class="int-in will-rise text-soft mt-5">{{ $p }}</p>
        @endforeach

        @if ($d['action'] !== '')
            <a href="{{ Sections::href($d['url']) }}" class="int-in will-rise btn mt-8">{{ $d['action'] }} {!! Sections::ARROW !!}</a>
        @endif
    </div>
    @include('website.partials.integration-groups', ['class' => 'md:col-span-6 md:col-start-7', 'groups' => Sections::logoGroups($d)])
</section>
