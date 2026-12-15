@php
    use App\Support\Sections;

    $id = Sections::id('contact-title', $n);
@endphp

<section @if ($d['anchor'] !== '') id="{{ $d['anchor'] }}" @endif class="wrap pb-[var(--sec-gap)]" aria-labelledby="{{ $id }}">
    <div class="panel bg-accent-tint grid gap-10 overflow-hidden rounded-[28px] p-6 md:grid-cols-12 md:p-12">
        <div class="md:col-span-5 md:py-4">
            <h2 id="{{ $id }}" class="t-head">
                <span class="line"><span>{{ $d['title'] }}</span></span>
            </h2>
            <p class="contact-in will-rise text-soft mt-5 max-w-[36ch]">{{ $d['text'] }}</p>
            @if ($d['image'] !== '')
                <figure class="contact-in will-rise mt-8 hidden overflow-hidden rounded-[var(--radius)] md:block">
                    <x-section-picture
                        :src="$d['image']"
                    :data-ps-photo="\App\Support\Sections::photo('image')"
                        :alt="$d['image_alt']"
                        sizes="(min-width: 768px) 36vw, 92vw"
                        class="aspect-[4/3] w-full object-cover"
                    />
                </figure>
            @endif
        </div>

        <div class="contact-in will-rise card p-6 md:col-span-7 md:p-10">
            @include('website.partials.contact-form', ['from' => $ctx['from'] ?? 'home', 'formTitle' => $d['form_title'], 'formText' => $d['form_text']])
        </div>
    </div>
</section>
