@php
    $align = ['left' => 'Left', 'center' => 'Centre', 'right' => 'Right'];
@endphp

<template x-if="block.type === 'intro'">
    <x-admin.content-editor.section title="Content">
        <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional, e.g. About us" />
        <x-admin.content-editor.textarea label="Headline" model="block.heading" rows="2" />
        <x-admin.content-editor.rich label="Lead" model="block.lead" rows="4" hint="One or two sentences." />
    </x-admin.content-editor.section>
</template>

<template x-if="block.type === 'banner'">
    <div>
        <x-admin.content-editor.section title="Image">
            <x-admin.content-editor.image model="block.image" ratio="'4 / 3'" y="30" hint="Shown about 4:3, taller beside long text. Use 1200 × 900 px." />
            <x-admin.content-editor.segmented
                label="Image position"
                get="block.reverse ? 'right' : 'left'"
                set="block.reverse = VALUE === 'right'"
                :options="['left' => 'Left', 'right' => 'Right']"
            />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Content">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" />
            <x-admin.content-editor.textarea label="Headline" model="block.heading" rows="2" hint="Keep it to a few words." />
            <x-admin.content-editor.rich label="Text" model="block.text" rows="4" hint="Press Enter to start a new paragraph." />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="List">
            <x-admin.content-editor.segmented
                label="Style"
                get="block.listStyle"
                set="setListStyle(block, VALUE)"
                :options="['none' => 'None', 'points' => 'Ticks', 'steps' => 'Steps']"
            />
            <div x-show="block.listStyle !== 'none'">
                <x-admin.content-editor.items
                    list="block.items"
                    create="{ strong: '', text: '' }"
                    title="item.strong || item.text.replace(/<[^>]+>/g, '')"
                    add-label="Add a line"
                    max="8"
                >
                    <x-admin.content-editor.text label="Bold start" model="item.strong" placeholder="e.g. Step one" />
                    <x-admin.content-editor.rich label="Rest of the line" model="item.text" rows="2" />
                </x-admin.content-editor.items>
            </div>
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Colours">
            <x-admin.content-editor.colour label="Background" model="block.background" swatches="BANNER_COLOURS" />
            <x-admin.content-editor.toggle label="White text" model="block.light" hint="Turn on for dark backgrounds." />
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'features'">
    <div>
        <x-admin.content-editor.section title="Heading">
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Cards">
            <p class="-mt-1 mb-2 text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                On the page, use a card’s “Move” handle (or its text) to move the whole card. Drag its photo to position it, or drop the photo on another card to swap them.
            </p>
            <x-admin.content-editor.items
                list="block.items"
                create="{ title: '', text: '', image: { src: '', alt: '' } }"
                title="item.title"
                add-label="Add a card"
                min="1"
                max="8"
            >
                <x-admin.content-editor.text label="Title" model="item.title" />
                <x-admin.content-editor.rich label="Text" model="item.text" rows="3" />
                <x-admin.content-editor.image label="Image" model="item.image" ratio="'16 / 10'" optional hint="Shown 16:10. Use 1200 × 750 px." />
            </x-admin.content-editor.items>
        </x-admin.content-editor.section>
        <x-admin.content-editor.layout noun="cards" />
    </div>
</template>

<template x-if="block.type === 'team'">
    <div>
        <x-admin.content-editor.section title="Heading">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional, e.g. Our team" />
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="People">
            <p class="-mt-1 mb-2 text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                On the page, use a card’s “Move” handle (or its text) to move the whole card. Drag its photo to position it, or drop the photo on another card to swap them.
            </p>
            <x-admin.content-editor.items
                list="block.items"
                create="{ image: { src: '', alt: '' }, name: '', role: '', bio: '', url: '' }"
                title="item.name"
                add-label="Add a person"
                min="1"
                max="24"
            >
                <x-admin.content-editor.image
                    label="Photo"
                    model="item.image"
                    ratio="'1 / 1'"
                    y="0"
                    optional
                    hint="Shown square (1:1). Use 800 × 800 px or larger."
                />
                <x-admin.content-editor.text label="Name" model="item.name" />
                <x-admin.content-editor.text label="Role" model="item.role" placeholder="e.g. Technical Architect" />
                <x-admin.content-editor.rich label="Short bio" model="item.bio" rows="3" placeholder="Optional" />
                <x-admin.content-editor.text
                    label="Profile link"
                    model="item.url"
                    placeholder="https://www.linkedin.com/in/…"
                    hint="Optional. LinkedIn links show as “LinkedIn”."
                />
            </x-admin.content-editor.items>
        </x-admin.content-editor.section>
        <x-admin.content-editor.layout noun="people" />
    </div>
</template>

<template x-if="block.type === 'tiles'">
    <div>
        <x-admin.content-editor.section title="Heading">
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Tiles">
            <x-admin.content-editor.items
                list="block.items"
                create="{ image: { src: '', alt: '' }, caption: '' }"
                title="item.caption || ('Image ' + (i + 1))"
                add-label="Add a tile"
                min="1"
                max="4"
            >
                <x-admin.content-editor.image model="item.image" ratio="'4 / 5'" hint="Shown tall, 4:5. Use 960 × 1200 px (portrait)." />
                <x-admin.content-editor.text label="Caption" model="item.caption" placeholder="Optional, shown on the image" />
            </x-admin.content-editor.items>
        </x-admin.content-editor.section>
        <x-admin.content-editor.layout noun="tiles" />
    </div>
</template>

<template x-if="block.type === 'wide'">
    <div>
        <x-admin.content-editor.section title="Image">
            <x-admin.content-editor.image model="block.image" ratio="'16 / 9'" hint="Shown 16:9, full width. Use 1920 × 1080 px." />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Text over the image">
            <x-admin.content-editor.text label="Headline" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Text" model="block.text" rows="3" placeholder="Optional" />
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'text'">
    <x-admin.content-editor.section title="Content">
        <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional" />
        <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
        <x-admin.content-editor.rich label="Text" model="block.body" rows="10" hint="Press Enter to start a new paragraph." />
    </x-admin.content-editor.section>
</template>

<template x-if="block.type === 'quote'">
    <x-admin.content-editor.section title="Content">
        <x-admin.content-editor.textarea label="Quote" model="block.text" rows="4" />
        <x-admin.content-editor.text label="Who said it" model="block.by" placeholder="e.g. Priya, Mumbai" />
    </x-admin.content-editor.section>
</template>

<template x-if="block.type === 'note'">
    <x-admin.content-editor.section title="Content">
        <x-admin.content-editor.text label="Bold label" model="block.label" placeholder="e.g. Key takeaway" />
        <x-admin.content-editor.rich label="Text" model="block.text" rows="4" />
    </x-admin.content-editor.section>
</template>

<template x-if="block.type === 'rich'">
    <x-admin.content-editor.section title="Rich text">
        <p class="text-[12.5px] leading-5 text-slate-600 dark:text-slate-300">
            Edit this block right on the page. Use the toolbar for headings, lists, links, tables and images.
        </p>
    </x-admin.content-editor.section>
</template>

<template x-if="block.type === 'cta'">
    <div>
        <x-admin.content-editor.section title="Content">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional" />
            <x-admin.content-editor.textarea label="Headline" model="block.heading" rows="2" />
            <x-admin.content-editor.rich label="Text" model="block.text" rows="3" placeholder="Optional" />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Buttons">
            <x-admin.content-editor.text label="Main button text" model="block.primary.label" />
            <x-admin.content-editor.text label="Main button link" model="block.primary.url" placeholder="/contact or https://…" />
            <x-admin.content-editor.text label="Second button text" model="block.secondary.label" placeholder="Optional" />
            <div x-show="block.secondary.label">
                <x-admin.content-editor.text label="Second button link" model="block.secondary.url" />
            </div>
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">Leave a button's text empty to hide it.</p>
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Colours">
            <x-admin.content-editor.colour label="Background" model="block.background" />
            <x-admin.content-editor.toggle label="White text" model="block.light" hint="Turn on for dark backgrounds." />
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'pricing'">
    <div>
        <x-admin.content-editor.section title="Content">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional, e.g. Pricing" />
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
            <x-admin.content-editor.text label="Small print" model="block.note" placeholder="Optional, e.g. Prices exclude taxes." />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Billing switch">
            <x-admin.content-editor.toggle
                label="Two price options"
                model="block.toggle"
                hint="Shows a switch, e.g. Monthly / Yearly, and a second price on each plan."
            />
            <div x-show="block.toggle" class="space-y-3.5">
                <div class="grid grid-cols-2 gap-2">
                    <x-admin.content-editor.text label="First option" model="block.labelA" placeholder="Monthly" />
                    <x-admin.content-editor.text label="Second option" model="block.labelB" placeholder="Yearly" />
                </div>
                <x-admin.content-editor.text label="Tag on second option" model="block.saveB" placeholder="Optional, e.g. Save 20%" />
            </div>
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Plans">
            <x-admin.content-editor.items
                list="block.items"
                create="{ name: 'New plan', badge: '', text: '', price: '$0', oldPrice: '', period: '/mo', save: '', price2: '', oldPrice2: '', period2: '', save2: '', features: 'First feature\nSecond feature', button: { label: 'Choose plan', url: '' }, featured: false }"
                title="item.name"
                add-label="Add a plan"
                min="1"
                max="4"
            >
                <x-admin.content-editor.text label="Plan name" model="item.name" />
                <x-admin.content-editor.text label="Short description" model="item.text" placeholder="Optional" />
                <x-admin.content-editor.toggle label="Highlight this plan" model="item.featured" hint="Coloured border and a filled button." />
                <x-admin.content-editor.text label="Badge" model="item.badge" placeholder="Optional, e.g. Most popular" />

                <p
                    class="pt-1 text-[11px] font-semibold tracking-wider text-slate-500 uppercase dark:text-slate-400"
                    x-text="block.toggle ? (block.labelA || 'First option') + ' price' : 'Price'"
                ></p>
                <div class="grid grid-cols-2 gap-2">
                    <x-admin.content-editor.text label="Price" model="item.price" placeholder="$29 or Custom" />
                    <x-admin.content-editor.text label="Per" model="item.period" placeholder="/mo" />
                    <x-admin.content-editor.text label="Old price" model="item.oldPrice" placeholder="Optional" />
                    <x-admin.content-editor.text label="Saving tag" model="item.save" placeholder="Optional" />
                </div>

                <div x-show="block.toggle" class="space-y-3">
                    <p
                        class="pt-1 text-[11px] font-semibold tracking-wider text-slate-500 uppercase dark:text-slate-400"
                        x-text="(block.labelB || 'Second option') + ' price'"
                    ></p>
                    <div class="grid grid-cols-2 gap-2">
                        <x-admin.content-editor.text label="Price" model="item.price2" placeholder="$24" />
                        <x-admin.content-editor.text label="Per" model="item.period2" placeholder="/mo, billed yearly" />
                        <x-admin.content-editor.text label="Old price" model="item.oldPrice2" placeholder="Optional" />
                        <x-admin.content-editor.text label="Saving tag" model="item.save2" placeholder="Optional" />
                    </div>
                </div>

                <x-admin.content-editor.textarea
                    label="Features"
                    model="item.features"
                    rows="5"
                    hint="One per line. Start a line with a dash (-) to show it as not included."
                />
                <div class="grid grid-cols-2 gap-2">
                    <x-admin.content-editor.text label="Button text" model="item.button.label" placeholder="Leave empty to hide" />
                    <x-admin.content-editor.text label="Button link" model="item.button.url" placeholder="/contact-us" />
                </div>
            </x-admin.content-editor.items>
        </x-admin.content-editor.section>
        <x-admin.content-editor.layout noun="plans" />
    </div>
</template>

<template x-if="block.type === 'form'">
    <div>
        <x-admin.content-editor.section title="Start from">
            <div class="grid grid-cols-3 gap-1.5">
                <template x-for="(label, kind) in FORM_PRESETS" :key="kind">
                    <button
                        type="button"
                        x-on:click="
                            confirm('Replace the questions in this form with the “' + label + '” set?') &&
                                applyFormPreset(block, kind)
                        "
                        class="h-8 cursor-pointer truncate rounded-md border border-slate-200 px-1.5 text-[12px] font-medium text-slate-600 transition hover:border-blue-400 hover:text-blue-700 dark:border-slate-700 dark:text-slate-300"
                        x-text="label"
                    ></button>
                </template>
            </div>
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">Replaces the questions below with a ready-made set.</p>
        </x-admin.content-editor.section>

        <x-admin.content-editor.section title="Text">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional" />
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
        </x-admin.content-editor.section>

        <x-admin.content-editor.section title="Form settings">
            <x-admin.content-editor.text
                label="Form name"
                model="block.title"
                placeholder="e.g. Demo request"
                hint="Shown in Enquiries so you know which form it came from."
            />
            <x-admin.content-editor.text label="Button text" model="block.submit" placeholder="Send" />
            <x-admin.content-editor.textarea label="Message after sending" model="block.success" rows="2" />
            <x-admin.content-editor.toggle label="Show in a white box" model="block.card" />
            <x-admin.content-editor.toggle
                label="Email the visitor a thank-you"
                model="block.thanks"
                hint="Needs an Email question. Uses the “Thank-you to the visitor” email template."
            />
        </x-admin.content-editor.section>

        <x-admin.content-editor.section title="Questions">
            <x-admin.content-editor.items list="block.items" create="newFormField()" title="item.label" add-label="Add a question" min="1" max="30">
                <x-admin.content-editor.text label="Question" model="item.label" />
                <div class="grid grid-cols-2 gap-2">
                    <x-admin.form.select
                        :id="false"
                        label="Answer type"
                        :options="\App\Support\PageForms::TYPE_LABELS"
                        :searchable="false"
                        :menu-width="200"
                        x-model="item.type"
                    />
                    <x-admin.form.select
                        :id="false"
                        label="Saved as"
                        :options="\App\Support\PageForms::ROLE_LABELS"
                        :searchable="false"
                        :menu-width="180"
                        x-model="item.role"
                    />
                </div>
                <p class="-mt-1 text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                    “Saved as” puts the answer in the matching Enquiries field (Name, Email…). Other answers are listed by their question.
                </p>
                <x-admin.content-editor.toggle label="Required" model="item.required" />
                <x-admin.content-editor.segmented label="Width" model="item.width" :options="['full' => 'Full row', 'half' => 'Half row']" />
                <div x-show="fieldHasOptions(item)">
                    <x-admin.content-editor.textarea label="Choices" model="item.options" rows="4" hint="One per line." />
                </div>
                <div x-show="item.type !== 'checkbox' && ! fieldHasOptions(item) && item.type !== 'date'">
                    <x-admin.content-editor.text label="Placeholder" model="item.placeholder" placeholder="Optional hint inside the box" />
                </div>
                <x-admin.content-editor.text label="Help text" model="item.help" placeholder="Optional, shown under the question" />
                <div x-show="fieldHasLength(item) || item.type === 'number'" class="grid grid-cols-2 gap-2">
                    <x-admin.content-editor.text label="Minimum" model="item.min" placeholder="Optional" />
                    <x-admin.content-editor.text label="Maximum" model="item.max" placeholder="Optional" />
                </div>
                <p x-show="fieldHasLength(item)" class="-mt-1 text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">Number of characters.</p>
            </x-admin.content-editor.items>
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                Answers are checked in the browser and again on the server before they are saved to Enquiries, with the page link they came from.
            </p>
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'contactinfo'">
    <div>
        <x-admin.content-editor.section title="Text">
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Show">
            <x-admin.content-editor.toggle label="Email addresses" model="block.show.email" />
            <x-admin.content-editor.toggle label="Phone numbers" model="block.show.phone" />
            <x-admin.content-editor.toggle label="Addresses" model="block.show.address" />
            <x-admin.content-editor.toggle label="Social links" model="block.show.social" />
            <x-admin.content-editor.toggle label="Map" model="block.show.map" hint="From the first address that has a Google Maps embed." />
            <x-admin.content-editor.segmented label="Look" model="block.design" :options="['cards' => 'Cards', 'inline' => 'Simple list']" />
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                Always shows the latest details from
                <a href="{{ route('admin.settings.index', ['tab' => 'basic']) }}" target="_blank" class="font-medium text-blue-600 hover:underline dark:text-blue-400">Settings → Business profile</a>,
                so you only update them in one place.
            </p>
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'announce'">
    <div>
        <x-admin.content-editor.section title="Content">
            <x-admin.content-editor.text label="Badge" model="block.badge" placeholder="Optional, e.g. New" />
            <x-admin.content-editor.textarea label="Message" model="block.text" rows="2" />
            <x-admin.content-editor.text label="Link text" model="block.link.label" placeholder="Optional, e.g. Read more" />
            <div x-show="block.link.label">
                <x-admin.content-editor.text label="Link" model="block.link.url" placeholder="/blog or https://…" />
            </div>
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Colours">
            <x-admin.content-editor.colour label="Background" model="block.background" swatches="BANNER_COLOURS" />
            <x-admin.content-editor.toggle label="White text" model="block.light" hint="Turn on for dark backgrounds." />
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'video'">
    <div>
        <x-admin.content-editor.section title="Video">
            <x-admin.content-editor.text label="Video link" model="block.url" placeholder="https://www.youtube.com/watch?v=… or a .mp4 link" />
            <p
                class="text-[11.5px] leading-4"
                :class="videoInfo(block.url) ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'"
                x-text="
                    videoInfo(block.url)
                        ? '✓ ' + videoInfo(block.url).label + ' found'
                        : block.url.trim()
                          ? 'This link is not a YouTube, Vimeo or video file (.mp4, .webm) link.'
                          : 'YouTube, Vimeo, or a video file link. Upload videos in Media Library and paste the file link here.'
                "
            ></p>
            <div x-show="videoInfo(block.url)?.kind === 'file'">
                <x-admin.content-editor.toggle
                    label="Play on its own"
                    model="block.autoplay"
                    hint="Starts muted and loops, without a play button. Good for short product clips."
                />
            </div>
            <x-admin.content-editor.segmented
                label="Shape"
                model="block.ratio"
                :options="['16x9' => '16:9', '4x3' => '4:3', '1x1' => '1:1', '9x16' => '9:16']"
            />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Cover image">
            <x-admin.content-editor.image label="Cover" model="block.image" ratio="block.ratio.replace('x', ' / ')" optional hint="Use the same shape as the video, e.g. 1920 × 1080 px for 16:9." />
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                Shown until someone presses play. YouTube videos use their own thumbnail when this is empty.
            </p>
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Text">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional" />
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
            <x-admin.content-editor.text label="Caption" model="block.caption" placeholder="Optional, shown under the video" />
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'logos'">
    <div>
        <x-admin.content-editor.section title="Content">
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional, e.g. Trusted by" />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Look">
            <x-admin.content-editor.segmented label="Show as" model="block.display" :options="['grid' => 'Grid', 'marquee' => 'Scrolling row']" />
            <x-admin.content-editor.segmented label="Logo size" model="block.size" :options="['sm' => 'Small', 'md' => 'Medium', 'lg' => 'Large']" />
            <x-admin.content-editor.toggle label="Grey until hovered" model="block.grey" hint="Keeps mixed brand colours calm." />
            <x-admin.content-editor.toggle label="Show in boxes" model="block.boxed" hint="A light card behind each logo." />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Logos">
            <x-admin.content-editor.items
                list="block.items"
                create="{ image: { src: '', alt: '' }, name: 'New logo', url: '' }"
                title="item.name"
                add-label="Add a logo"
                min="1"
                max="24"
            >
                <x-admin.content-editor.text label="Name" model="item.name" hint="Shown as text if there is no image." />
                <x-admin.content-editor.image label="Logo image" model="item.image" optional hint="Never cropped. A transparent PNG, about 400 × 160 px." />
                <x-admin.content-editor.text label="Link" model="item.url" placeholder="Optional, https://…" />
            </x-admin.content-editor.items>
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">PNG or SVG logos on a transparent background look best.</p>
        </x-admin.content-editor.section>
        <div x-show="block.display !== 'marquee'">
            <x-admin.content-editor.layout noun="logos" />
        </div>
    </div>
</template>

<template x-if="block.type === 'beforeafter'">
    <div>
        <x-admin.content-editor.section title="Images">
            <x-admin.content-editor.image label="Before" model="block.before" ratio="block.ratio.replace('x', ' / ')" hint="Use the same size for both images, matching the shape chosen below." />
            <x-admin.content-editor.text label="Before label" model="block.beforeLabel" placeholder="Before" />
            <x-admin.content-editor.image label="After" model="block.after" ratio="block.ratio.replace('x', ' / ')" hint="Use the same size for both images, matching the shape chosen below." />
            <x-admin.content-editor.text label="After label" model="block.afterLabel" placeholder="After" />
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">Use two images of the same size for the cleanest result.</p>
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Slider">
            <label class="block">
                <span class="flex items-center justify-between text-[12.5px] font-medium text-slate-700 dark:text-slate-200">
                    Starting position
                    <span class="text-slate-500" x-text="block.start + '%'"></span>
                </span>
                <input type="range" min="5" max="95" step="5" x-model.number="block.start" class="mt-2 w-full accent-blue-600" />
            </label>
            <x-admin.content-editor.segmented
                label="Shape"
                model="block.ratio"
                :options="['16x9' => '16:9', '4x3' => '4:3', '1x1' => '1:1', '9x16' => '9:16']"
            />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Text">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional" />
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
            <x-admin.content-editor.text label="Caption" model="block.caption" placeholder="Optional" />
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'gallery'">
    <div>
        <x-admin.content-editor.section title="Gallery">
            <x-admin.form.select
                :id="false"
                label="Which gallery"
                :options="[]"
                placeholder="Choose a gallery…"
                empty-message="No active galleries yet"
                x-model="block.galleryId"
                x-effect="options = galleries.map((gallery) => ({ value: String(gallery.id), label: gallery.title, description: gallery.count + (gallery.count === 1 ? ' item' : ' items') }))"
            />
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                <span x-show="galleries.length">The page always shows the gallery's latest photos and videos.</span>
                <span x-show="! galleries.length">You have no active galleries yet.</span>
                <a x-show="galleriesUrl" :href="galleriesUrl" target="_blank" class="font-medium text-blue-600 hover:underline dark:text-blue-400">
                    Manage galleries
                </a>
            </p>
            <label class="block">
                <span class="block text-[12.5px] font-medium text-slate-700 dark:text-slate-200">Show at most</span>
                <input
                    type="number"
                    min="0"
                    max="200"
                    x-model.number="block.limit"
                    class="{{ \App\Support\FormField::controlClasses() }} mt-1.5 h-9 px-3 text-[13px]"
                />
                <span class="mt-1 block text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">0 shows everything.</span>
            </label>
            <x-admin.content-editor.toggle label="Show captions" model="block.captions" />
            <x-admin.content-editor.toggle label="Open full screen on click" model="block.lightbox" hint="With arrows to move through the gallery." />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Text">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional" />
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
        </x-admin.content-editor.section>
        <x-admin.content-editor.layout noun="photos" />
    </div>
</template>

<template x-if="block.type === 'table'">
    <div>
        <x-admin.content-editor.section title="Content">
            <x-admin.content-editor.text label="Small label" model="block.eyebrow" placeholder="Optional" />
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
            <x-admin.content-editor.text label="Small print" model="block.note" placeholder="Optional, shown under the table" />
        </x-admin.content-editor.section>

        <x-admin.content-editor.section title="Design">
            <div>
                <p class="text-[12.5px] font-medium text-slate-700 dark:text-slate-200">Look</p>
                <div class="mt-1.5 grid grid-cols-3 gap-1.5" role="radiogroup" aria-label="Table look">
                    <template x-for="(name, value) in TABLE_DESIGNS" :key="value">
                        <button
                            type="button"
                            role="radio"
                            x-on:click="block.design = value"
                            :aria-checked="block.design === value"
                            class="h-8 cursor-pointer truncate rounded-md border px-1.5 text-[12px] font-medium transition"
                            :class="block.design === value ? 'border-blue-600 bg-blue-50 text-blue-700 dark:border-blue-400 dark:bg-blue-500/10 dark:text-blue-200' : 'border-slate-200 text-slate-600 hover:border-slate-300 hover:text-slate-900 dark:border-slate-700 dark:text-slate-300 dark:hover:text-white'"
                            x-text="name"
                        ></button>
                    </template>
                </div>
            </div>

            <x-admin.form.select
                :id="false"
                label="Highlight a column"
                :options="['' => 'None']"
                :searchable="false"
                hint="Gives one column a coloured header and tinted cells, e.g. your product."
                x-model="block.highlight"
                x-effect="options = [{ value: '', label: 'None' }, ...block.columns.map((column) => ({ value: column.key, label: column.label || 'Untitled column' }))]"
            />

            <x-admin.content-editor.toggle label="First column as row labels" model="block.rowHeads" hint="Makes the first column bold." />
            <x-admin.content-editor.toggle
                label="Keep first column in view"
                model="block.sticky"
                hint="When the table scrolls sideways, the first column stays put."
            />
            <x-admin.content-editor.segmented
                label="On phones"
                model="block.mobile"
                :options="['scroll' => 'Scroll sideways', 'stack' => 'Stack as cards']"
            />
        </x-admin.content-editor.section>

        <x-admin.content-editor.section title="Columns">
            <x-admin.content-editor.items list="block.columns" create="newColumn()" title="item.label" add-label="Add a column" min="1" max="8">
                <x-admin.content-editor.text label="Heading" model="item.label" />
                <x-admin.content-editor.toggle label="Centre this column" model="item.center" />
            </x-admin.content-editor.items>
        </x-admin.content-editor.section>

        <x-admin.content-editor.section title="Rows">
            <x-admin.content-editor.items list="block.items" create="newRow()" title="rowTitle(block, item)" add-label="Add a row" min="1" max="60">
                <template x-for="column in block.columns" :key="column.key">
                    <label class="block">
                        <span
                            class="block text-[12.5px] font-medium text-slate-700 dark:text-slate-200"
                            x-text="column.label || 'Untitled column'"
                        ></span>
                        <textarea
                            x-model="item.cells[column.key]"
                            rows="1"
                            class="{{ \App\Support\FormField::controlClasses() }} mt-1.5 resize-y px-3 py-2 text-[13px] leading-5"
                        ></textarea>
                    </label>
                </template>
            </x-admin.content-editor.items>
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                Start a cell with
                <strong>+</strong>
                for a tick,
                <strong>x</strong>
                for a cross or
                <strong>~</strong>
                for partly, e.g. “+ Included” or just “+”.
            </p>
        </x-admin.content-editor.section>
    </div>
</template>

<template x-if="block.type === 'faq'">
    <div>
        <x-admin.content-editor.section title="Content">
            <x-admin.content-editor.text label="Heading" model="block.heading" placeholder="Optional" />
            <x-admin.content-editor.rich label="Intro" model="block.intro" rows="2" placeholder="Optional" />
        </x-admin.content-editor.section>
        <x-admin.content-editor.section title="Questions">
            <x-admin.content-editor.items list="block.items" create="{ q: '', a: '' }" title="item.q" add-label="Add a question" min="1" max="30">
                <x-admin.content-editor.textarea label="Question" model="item.q" rows="2" />
                <x-admin.content-editor.rich label="Answer" model="item.a" rows="4" hint="Press Enter to start a new paragraph." />
            </x-admin.content-editor.items>
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
                On the site, answers open when a question is clicked. All answers are shown here so you can edit them.
            </p>
        </x-admin.content-editor.section>
    </div>
</template>

<div x-show="block.type !== 'section'">
<x-admin.content-editor.section title="Style">
    <div x-show="hasStyle('align')">
        <x-admin.content-editor.segmented label="Alignment" get="styleValue('align')" set="setStyle({ align: VALUE })" :options="$align" />
    </div>
    <div x-show="hasStyle('size')">
        <x-admin.content-editor.segmented
            label="Heading size"
            get="styleValue('size')"
            set="setStyle({ size: VALUE })"
            :options="['sm' => 'Small', 'md' => 'Medium', 'lg' => 'Large']"
        />
    </div>
    <div x-show="hasStyle('width')">
        <x-admin.content-editor.segmented
            label="Width"
            get="styleValue('width')"
            set="setStyle({ width: VALUE })"
            :options="['narrow' => 'Narrow', 'wide' => 'Wide', 'full' => 'Full']"
        />
    </div>
    <div x-show="hasStyle('bg')" class="space-y-3.5">
        <x-admin.content-editor.toggle label="Background colour" get="!!block.style?.bg" set="toggleBg(VALUE)" />
        <div x-show="block.style?.bg" class="space-y-3.5">
            <x-admin.content-editor.colour label="Colour" model="block.style.bg" />
            <x-admin.content-editor.toggle
                label="White text"
                get="!!block.style?.light"
                set="setStyle({ light: VALUE })"
                hint="Turn on for dark backgrounds."
            />
        </div>
    </div>
    <div x-show="hasStyle('space')">
        <x-admin.content-editor.segmented
            label="Space around"
            get="styleValue('space')"
            set="setStyle({ space: VALUE })"
            :options="['tight' => 'Tight', 'normal' => 'Normal', 'roomy' => 'Roomy', 'xl' => 'Extra']"
        />
    </div>
</x-admin.content-editor.section>
</div>

<template x-if="block.type === 'section'">
    <div>
        <x-admin.content-editor.section title="Content">
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400" x-text="sectionDef(block).description"></p>
            <p x-show="sectionError" x-cloak x-text="sectionError" class="text-[12px] text-red-600"></p>
            <template x-for="f in sectionDef(block).fields.filter((f) => f.type !== 'list' && ! f.advanced)" :key="f.key">
                <x-admin.content-editor.section-field target="block.data" field="f" />
            </template>
        </x-admin.content-editor.section>

        <template x-for="f in sectionDef(block).fields.filter((f) => f.type === 'list')" :key="f.key">
            <section class="space-y-3.5 border-b border-slate-200 px-4 py-4 last:border-b-0 dark:border-slate-800">
                <h3 class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase dark:text-slate-400" x-text="f.label"></h3>
                <template x-if="Array.isArray(block.data[f.key])">
                    <x-admin.content-editor.items
                        list="block.data[f.key]"
                        create="newSectionItem(f)"
                        title="sectionItemTitle(item, f)"
                        add-label="Add another"
                        max="40"
                    >
                        <template x-for="sf in f.fields" :key="sf.key">
                            <x-admin.content-editor.section-field target="item" field="sf" />
                        </template>
                    </x-admin.content-editor.items>
                </template>
                <button
                    type="button"
                    x-show="! Array.isArray(block.data[f.key])"
                    x-on:click="block.data[f.key] = []"
                    class="text-[12.5px] font-medium text-blue-600"
                >
                    Start a list
                </button>
            </section>
        </template>

        <template x-if="sectionDef(block).fields.some((f) => f.advanced)">
            <x-admin.content-editor.section title="Advanced">
                <template x-for="f in sectionDef(block).fields.filter((f) => f.advanced)" :key="f.key">
                    <x-admin.content-editor.section-field target="block.data" field="f" />
                </template>
            </x-admin.content-editor.section>
        </template>
    </div>
</template>
