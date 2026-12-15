<section class="wrap pb-[var(--sec-gap)]" aria-label="{{ $d['label'] }}">
    <div class="grid gap-4 md:grid-cols-12">
        @if ($d['image1'] !== '')
            <figure class="photo will-rise relative overflow-hidden rounded-[calc(var(--radius)+4px)] md:col-span-7">
                <x-section-picture
                    :src="$d['image1']"
                    :data-ps-photo="\App\Support\Sections::photo('image1')"
                    :alt="$d['alt1']"
                    sizes="(min-width: 768px) 56vw, 92vw"
                    class="aspect-[16/11] w-full scale-110 object-cover"
                />
            </figure>
        @endif

        @if ($d['image2'] !== '')
            <figure class="photo will-rise relative overflow-hidden rounded-[calc(var(--radius)+4px)] md:col-span-5">
                <x-section-picture
                    :src="$d['image2']"
                    :data-ps-photo="\App\Support\Sections::photo('image2')"
                    :alt="$d['alt2']"
                    sizes="(min-width: 768px) 40vw, 92vw"
                    class="aspect-[16/11] w-full scale-110 object-cover md:aspect-auto md:h-full"
                />
            </figure>
        @endif
    </div>
</section>
