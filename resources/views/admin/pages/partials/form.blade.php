<div
    x-data="pageForm({
                title: @js(old('title', $page->title ?? '')),
                slug: @js(old('slug', $page->slug ?? '')),
            })"
>
    <x-admin.form-grid>
        <x-admin.card title="Page details" text="The page name and its web address." icon="file-text">
            <div class="space-y-5">
                <x-admin.form.input name="title" label="Page title" required x-model="title" :value="$page->title ?? ''" placeholder="e.g. About Us">
                    <x-slot:leftIcon>
                        <x-admin.icon name="file" class="h-4 w-4" />
                    </x-slot>
                </x-admin.form.input>

                @if (isset($page) && $page->isSystem())
                    <div class="rounded-lg border border-blue-100 bg-blue-50/60 px-4 py-3 text-sm text-slate-700 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-slate-200">
                        <p class="flex items-center gap-1.5 font-medium">
                            <x-admin.icon name="globe" class="h-4 w-4 text-blue-600" />
                            Built-in page at
                            <a href="{{ \App\Support\SystemPages::url($page->system_key) }}" target="_blank" class="font-mono text-blue-700 underline-offset-2 hover:underline dark:text-blue-300">
                                {{ \App\Support\SystemPages::url($page->system_key) }}
                            </a>
                        </p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Its address is fixed. Edit, add, reorder or remove sections in the builder below. Turning the page off shows the original version of the page.
                        </p>
                    </div>
                @else
                <div>
                    <x-admin.form.input
                        name="slug"
                        label="Slug"
                        required
                        x-model="slug"
                        x-on:input="onSlugInput"
                        :value="$page->slug ?? ''"
                        placeholder="e.g. privacy-policy"
                    >
                        <x-slot:leftIcon>
                            <x-admin.icon name="link" class="h-4 w-4" />
                        </x-slot>
                    </x-admin.form.input>
                    <p class="mt-1.5 flex min-w-0 items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                        <x-admin.icon name="globe" class="h-3.5 w-3.5 shrink-0" />
                        <span class="shrink-0">Public URL:</span>
                        <span class="truncate font-mono text-slate-700 dark:text-slate-300">
                            {{ url('/') }}/
                            <span x-text="slug || 'your-slug'"></span>
                        </span>
                    </p>
                </div>
                @endif
            </div>
        </x-admin.card>

        <x-admin.card title="Content" text="The body of the page, built from ready-made layouts and blocks." icon="newspaper">
            <x-admin.content-editor
                name="content"
                kind="page"
                label="Page content"
                required
                :value="$page->content ?? ''"
                :images="[isset($page) && $page->featured_image ? asset('storage/' . $page->featured_image) : null]"
            />
        </x-admin.card>

        <x-slot:aside>
            <x-admin.card title="Publishing" icon="calendar">
                <div class="space-y-5">
                    <x-admin.form.select
                        name="status"
                        label="Status"
                        required
                        :options="\App\Enums\CommonStatusEnum::dotOptions()"
                        :value="isset($page) ? $page->status->value : \App\Enums\CommonStatusEnum::ACTIVE->value"
                    />

                    <x-admin.form.date-picker
                        name="published_at"
                        label="Publish date"
                        with-time
                        :value="isset($page) && $page->published_at ? $page->published_at->format('Y-m-d\TH:i') : ''"
                        hint="Leave empty to publish now. A future date schedules the page."
                    />
                </div>
            </x-admin.card>

            <x-admin.card title="Banner image" icon="image">
                <x-admin.image-upload
                    name="featured_image"
                    preset="page"
                    label="Page banner"
                    :current="isset($page) && $page->featured_image ? asset('storage/' . $page->featured_image) : null"
                />
                <x-admin.form.input
                    name="featured_image_alt"
                    label="Alt text"
                    wrapper-class="mt-4"
                    maxlength="255"
                    :value="$page->featured_image_alt ?? ''"
                    placeholder="Describe the image, e.g. Team reviewing AI test results"
                    hint="Read out by screen readers and used by search engines. Leave empty to use the title."
                />
            </x-admin.card>
            <x-admin.card title="SEO" icon="globe">
                <p class="text-sm leading-6 text-slate-600 dark:text-slate-300">
                    Filled in automatically when you save: the title becomes the meta title, the opening text the meta description and the banner
                    image the share image.
                </p>
                <p class="mt-2 text-xs leading-5 text-slate-500 dark:text-slate-400">
                    They keep updating with the page until you change them in SEO; after that your wording is kept.
                </p>
                @if (isset($page) && $page->seo)
                    @can('admin.seo.edit')
                        <x-admin.button variant="secondary" size="sm" class="mt-3" :href="route('admin.seo.edit', $page->seo->id)" icon="pencil">
                            Edit SEO
                        </x-admin.button>
                    @endcan
                @endif
            </x-admin.card>
        </x-slot>
    </x-admin.form-grid>
</div>

@push('scripts')
    <script defer>
        function pageForm(initial) {
            return {
                title: initial.title || '',
                slug: initial.slug || '',
                slugManuallyEdited: false,

                init() {
                    this.$watch('title', (value) => {
                        if (!this.slugManuallyEdited) {
                            this.slug = this.generateSlug(value);
                        }
                    });
                },

                onSlugInput() {
                    this.slugManuallyEdited = true;
                    if (this.slug.trim() === '') {
                        this.slugManuallyEdited = false;
                    }
                },

                generateSlug(value) {
                    return value
                        .toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-');
                },
            };
        }
    </script>
@endpush
