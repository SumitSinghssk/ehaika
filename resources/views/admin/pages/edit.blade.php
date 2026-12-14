<x-admin :breadcrumb="[
    ['label' => 'Pages', 'url' => route('admin.pages.index')],
    ['label' => 'Edit Page']
]">
    <x-admin.form-page
        :action="route('admin.pages.update', $page->id)"
        method="PUT"
        upload
        title="Edit page"
        :description="$page->title"
        :back="route('admin.pages.index')"
        submit="Save changes"
        submitting="Saving…"
    >
        <x-slot:actions>
            @php($publicUrl = $page->isSystem() && \App\Support\SystemPages::get($page->system_key) ? \App\Support\SystemPages::url($page->system_key) : ($page->slug ? route('page.show', $page->slug) : null))
            @if ($publicUrl)
                <x-admin.button variant="secondary" :href="$publicUrl" target="_blank" icon="external-link">View page</x-admin.button>
            @endif

            @if ($page->seo)
                @can('admin.seo.edit')
                    <x-admin.button variant="secondary" :href="route('admin.seo.edit', $page->seo->id)" icon="globe">Edit SEO</x-admin.button>
                @endcan
            @else
                @can('admin.seo.create')
                    <x-admin.button
                        variant="secondary"
                        :href="route('admin.seo.create', ['model_type' => 'page', 'model_id' => $page->id])"
                        icon="globe"
                    >
                        Add SEO
                    </x-admin.button>
                @endcan
            @endif

            @if ($page->isSystem())
                <x-admin.confirm-button
                    :action="route('admin.pages.restore-original', $page)"
                    title="Restore the original page?"
                    message="All sections go back to the original design and text. Your current edits to this page will be replaced."
                    confirm="Restore original"
                    tone="warning"
                    icon="refresh"
                    size="md"
                >
                    Restore original
                </x-admin.confirm-button>
            @endif

            @if (! $page->isSystem())
            @can('admin.pages.delete')
                <x-admin.delete-button
                    message="It will be moved to the Trash, where it can be restored."
                    :route="route('admin.pages.destroy', $page)"
                    title="Delete this page?"
                />
            @endcan
            @endif
        </x-slot>

        @include('admin.pages.partials.form')
    </x-admin.form-page>
</x-admin>
