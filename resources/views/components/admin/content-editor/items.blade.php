@props([
    'list',
    'create',
    'title',
    'addLabel' => 'Add an item',
    'min' => 0,
    'max' => 30,
])

<div
    class="space-y-2"
    x-data="{
        expanded: 0,
        dragFrom: null,
        dragTo: null,
        startDrag(event, index, list) {
            if (event.button > 0 || list.length < 2) return
            event.preventDefault()
            this.dragFrom = index
            this.dragTo = index
            const rows = Array.from(
                this.$root.querySelectorAll(':scope > [data-item-row]'),
            )
            const move = (e) => {
                let target = rows.length - 1
                for (let k = 0; k < rows.length; k++) {
                    const box = rows[k].getBoundingClientRect()
                    if (e.clientY < box.top + box.height / 2) {
                        target = k
                        break
                    }
                }
                this.dragTo = target
            }
            const stop = () => {
                removeEventListener('pointermove', move)
                removeEventListener('pointerup', stop)
                removeEventListener('pointercancel', stop)
                const from = this.dragFrom
                const to = this.dragTo
                this.dragFrom = null
                this.dragTo = null
                if (from === null || to === null || from === to) return
                const open = this.expanded
                this.reorderItem(list, from, to)
                if (open === from) this.expanded = to
                else if (from < open && to >= open) this.expanded = open - 1
                else if (from > open && to <= open) this.expanded = open + 1
            }
            addEventListener('pointermove', move)
            addEventListener('pointerup', stop)
            addEventListener('pointercancel', stop)
        },
        keyMove(event, index, list) {
            const delta =
                event.key === 'ArrowUp' ? -1 : event.key === 'ArrowDown' ? 1 : 0
            if (! delta) return
            event.preventDefault()
            const to = index + delta
            if (to < 0 || to >= list.length) return
            this.reorderItem(list, index, to)
            if (this.expanded === index) this.expanded = to
            else if (this.expanded === to) this.expanded = index
            this.$nextTick(() =>
                this.$root
                    .querySelectorAll(':scope > [data-item-row] [data-item-handle]')
                    [to]?.focus(),
            )
        },
        openItem({ list, index }, own) {
            if (list !== own) return
            this.expanded = index
            this.$nextTick(() =>
                this.$root
                    .querySelectorAll(':scope > [data-item-row]')
                    [index]?.scrollIntoView({ block: 'nearest' }),
            )
        },
    }"
    x-on:ps-open-item.window="openItem($event.detail, {{ $list }})"
>
    <template x-for="(item, i) in {{ $list }}" :key="item._k || i">
        <div
            data-item-row
            class="overflow-hidden rounded-lg border transition"
            :class="{
                'opacity-50': dragFrom === i,
                'border-blue-500 ring-2 ring-blue-500/20': dragFrom !== null && dragTo === i && dragFrom !== i,
                'border-slate-200 dark:border-slate-700': ! (dragFrom !== null && dragTo === i && dragFrom !== i),
            }"
        >
            <div class="flex items-center gap-1 bg-slate-50 pr-1 dark:bg-slate-800/60">
                <button
                    type="button"
                    data-item-handle
                    x-on:pointerdown="startDrag($event, i, {{ $list }})"
                    x-on:keydown="keyMove($event, i, {{ $list }})"
                    :disabled="{{ $list }}.length < 2"
                    class="ml-1 grid h-7 w-6 shrink-0 cursor-grab touch-none place-items-center rounded-md text-slate-400 hover:bg-slate-200/70 hover:text-slate-700 active:cursor-grabbing disabled:cursor-default disabled:opacity-30 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                    title="Drag to reorder · or use the arrow keys"
                    aria-label="Drag to reorder. With the keyboard, use the up and down arrow keys."
                    x-html="icon('grip', 'h-3.5 w-3.5')"
                ></button>
                <button
                    type="button"
                    x-on:click="expanded = expanded === i ? -1 : i"
                    :aria-expanded="expanded === i"
                    class="flex min-w-0 flex-1 cursor-pointer items-center gap-2 py-2 pr-2 pl-1 text-left"
                >
                    <span class="text-[11px] font-semibold text-slate-400" x-text="i + 1"></span>
                    <span class="truncate text-[12.5px] font-medium text-slate-800 dark:text-slate-100" x-text="{{ $title }} || 'Untitled'"></span>
                    <span
                        class="ml-auto shrink-0 text-slate-400 transition"
                        :class="expanded === i ? 'rotate-180' : ''"
                        x-html="icon('chevron', 'h-3.5 w-3.5')"
                    ></span>
                </button>
                <button
                    type="button"
                    title="Remove"
                    aria-label="Remove"
                    x-on:click="removeItem({{ $list }}, i, {{ (int) $min }})"
                    :disabled="{{ $list }}.length <= {{ (int) $min }}"
                    class="grid h-7 w-7 cursor-pointer place-items-center rounded-md text-slate-500 hover:bg-red-50 hover:text-red-600 disabled:cursor-default disabled:opacity-30 dark:hover:bg-red-500/10"
                    x-html="icon('trash', 'h-3.5 w-3.5')"
                ></button>
            </div>
            <div x-show="expanded === i" class="space-y-3 border-t border-slate-200 p-3 dark:border-slate-700">
                {{ $slot }}
            </div>
        </div>
    </template>

    <button
        type="button"
        x-show="{{ $list }}.length < {{ (int) $max }}"
        x-on:click="
            addItem({{ $list }}, {{ $create }}, {{ (int) $max }})
            expanded = {{ $list }}.length - 1
        "
        class="flex h-9 w-full cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-dashed border-slate-300 text-[12.5px] font-medium text-slate-600 transition hover:border-blue-400 hover:text-blue-700 dark:border-slate-700 dark:text-slate-300"
    >
        <span x-html="icon('plus', 'h-3.5 w-3.5')"></span>
        {{ $addLabel }}
    </button>
</div>
