@props([
    'noun' => 'cards',
])

<x-admin.content-editor.section title="Layout">
    <x-admin.content-editor.segmented
        label="Per row on desktop"
        model="block.layout.desktop"
        :options="['auto' => 'Auto', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6']"
    />
    <x-admin.content-editor.segmented
        label="Per row on tablet"
        model="block.layout.tablet"
        :options="['auto' => 'Auto', '1' => '1', '2' => '2', '3' => '3', '4' => '4']"
    />
    <x-admin.content-editor.segmented label="Per row on phones" model="block.layout.mobile" :options="['auto' => 'Auto', '1' => '1', '2' => '2']" />

    <x-admin.content-editor.toggle
        label="Swipe on desktop & tablet"
        model="block.layout.swipeDesktop"
        hint="Shows {{ $noun }} in one row that slides sideways, with arrow buttons. The numbers above set how many are visible at once."
    />
    <x-admin.content-editor.toggle
        label="Swipe on phones"
        model="block.layout.swipeMobile"
        hint="Off: {{ $noun }} sit under each other. On: they slide sideways and the next one peeks in."
    />

    <p class="text-[11.5px] leading-4 text-slate-500 dark:text-slate-400">
        Auto fits up to four on desktop, two on tablets and one on phones. Use the Desktop, Tablet and Mobile buttons at the top to check each size.
    </p>
</x-admin.content-editor.section>
