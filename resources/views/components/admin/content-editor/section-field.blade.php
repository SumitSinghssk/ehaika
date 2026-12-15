{{--
    One schema-driven field of a designed section.
    target: JS expression of the object holding the value (block.data or item)
    field:  JS expression of the field definition ({ key, label, type, help })
--}}
@props(['target', 'field'])

@php
    $control = \App\Support\FormField::controlClasses();
    $v = "{$target}[{$field}.key]";
@endphp

<div>
    <template x-if="['text', 'url'].includes({{ $field }}.type)">
        <label class="block">
            <span class="block text-[12.5px] font-medium text-slate-700 dark:text-slate-200" x-text="{{ $field }}.label"></span>
            <input
                type="text"
                x-model="{{ $v }}"
                :placeholder="{{ $field }}.type === 'url' ? '/contact-us, https://… or #section' : ''"
                class="{{ $control }} mt-1.5 h-9 px-3 text-[13px]"
            />
        </label>
    </template>

    <template x-if="{{ $field }}.type === 'textarea'">
        <label class="block">
            <span class="block text-[12.5px] font-medium text-slate-700 dark:text-slate-200" x-text="{{ $field }}.label"></span>
            <textarea x-model="{{ $v }}" rows="3" class="{{ $control }} mt-1.5 resize-y px-3 py-2 text-[13px] leading-5"></textarea>
        </label>
    </template>

    <template x-if="['paragraphs', 'lines'].includes({{ $field }}.type)">
        <label class="block" x-data="{ text: joinText({{ $v }}, {{ $field }}.type) }">
            <span class="block text-[12.5px] font-medium text-slate-700 dark:text-slate-200" x-text="{{ $field }}.label"></span>
            <textarea
                x-model="text"
                x-on:input="{{ $v }} = splitText(text, {{ $field }}.type)"
                :rows="{{ $field }}.type === 'paragraphs' ? 5 : 4"
                class="{{ $control }} mt-1.5 resize-y px-3 py-2 text-[13px] leading-5"
            ></textarea>
            <span
                class="mt-1 block text-[11.5px] leading-4 text-slate-400"
                x-show="! {{ $field }}.help"
                x-text="{{ $field }}.type === 'paragraphs' ? 'Leave an empty line between paragraphs.' : 'One per line.'"
            ></span>
        </label>
    </template>

    <template x-if="{{ $field }}.type === 'toggle'">
        <div class="flex items-start justify-between gap-3">
            <p class="text-[12.5px] font-medium text-slate-700 dark:text-slate-200" x-text="{{ $field }}.label"></p>
            <button
                type="button"
                role="switch"
                :aria-checked="!! {{ $v }}"
                :aria-label="{{ $field }}.label"
                x-on:click="{{ $v }} = ! {{ $v }}"
                class="relative mt-0.5 inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full transition"
                :class="{{ $v }} ? 'bg-blue-600' : 'bg-slate-300 dark:bg-slate-700'"
            >
                <span class="absolute top-0.5 left-0.5 h-4 w-4 rounded-full bg-white shadow transition" :class="{{ $v }} ? 'translate-x-4' : ''"></span>
            </button>
        </div>
    </template>

    <template x-if="{{ $field }}.type === 'image'">
        <div class="space-y-2" data-image-field>
            <p class="text-[12.5px] font-medium text-slate-700 dark:text-slate-200" x-text="{{ $field }}.label"></p>
            <div class="relative overflow-hidden rounded-lg border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-800/60">
                <img x-show="{{ $v }} && ! {{ $field }}.crop" :src="sectionImageUrl({{ $v }})" alt="" class="aspect-[16/9] w-full object-contain" />
                <template x-if="{{ $v }} && {{ $field }}.crop">
                    <x-admin.content-editor.crop
                        read="sectionImagePosition({{ $v }}, {{ $field }})"
                        write="(pos) => { {{ $v }} = placeSectionImage({{ $v }}, pos) }"
                        ratio="{{ $field }}.crop"
                        :zoomable="false"
                    />
                </template>
                <p x-show="! {{ $v }}" class="grid aspect-[16/9] place-items-center text-[12px] text-slate-400">No image</p>
                <div
                    x-show="sectionUploading === {{ $field }}.key"
                    x-cloak
                    class="absolute inset-0 grid place-items-center bg-white/70 dark:bg-slate-900/70"
                >
                    <span class="h-6 w-6 animate-spin rounded-full border-2 border-blue-600 border-t-transparent"></span>
                </div>
            </div>
            <div class="flex gap-1.5">
                <button
                    type="button"
                    x-on:click="$el.closest('[data-image-field]').querySelector('input[type=file]').click()"
                    class="inline-flex h-8 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white text-[12px] font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    <span x-html="icon('upload', 'h-3.5 w-3.5')"></span>
                    <span x-text="{{ $v }} ? 'Replace' : 'Upload'"></span>
                </button>
                <button
                    type="button"
                    x-show="{{ $v }}"
                    x-on:click="{{ $v }} = ''"
                    class="inline-flex h-8 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-[12px] font-medium text-slate-600 transition hover:text-red-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
                >
                    Remove
                </button>
                <input
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/heic,image/heif,image/avif"
                    class="hidden"
                    x-on:change="uploadSectionImage($event, {{ $target }}, {{ $field }}.key)"
                />
            </div>
            <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400" x-text="({{ $field }}.hint ? {{ $field }}.hint + ' ' : '') + 'JPG, PNG or WebP; large photos are resized automatically.'"></p>
        </div>
    </template>

    <p
        x-show="{{ $field }}.help && {{ $field }}.type !== 'image'"
        class="mt-1 text-[11.5px] leading-4 text-slate-500 dark:text-slate-400"
        x-text="{{ $field }}.help"
    ></p>
</div>
