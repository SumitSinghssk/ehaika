{{--
    The photo in the same shape the website shows it in. Drag it (or use the arrow keys) to choose
    which part stays in view.

    read:  JS expression returning { src, x, y, zoom }
    write: JS function taking { x, y, zoom }, or null to go back to the default
    ratio: JS expression of the CSS aspect ratio, e.g. "'16 / 10'"
--}}
@props(['read', 'write', 'ratio', 'x' => 50, 'y' => 50, 'zoomable' => true])

<div x-data="imageCrop(() => {{ $read }}, {{ $write }}, {{ (int) $x }}, {{ (int) $y }})" class="space-y-2">
    <div
        x-ref="frame"
        tabindex="0"
        role="application"
        aria-label="Photo position. Drag, or use the arrow keys, to choose which part is shown."
        :style="'aspect-ratio:' + ({{ $ratio }})"
        x-on:pointerdown="start($event)"
        x-on:keydown="nudge($event)"
        class="relative w-full touch-none overflow-hidden outline-none select-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-inset"
        :class="dragging ? 'cursor-grabbing' : canMove ? 'cursor-grab' : ''"
    >
        <img
            x-ref="photo"
            :src="value.src"
            :style="style"
            x-on:load="measure()"
            alt=""
            draggable="false"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover"
        />
        <div x-show="dragging" x-cloak class="pointer-events-none absolute inset-0 grid grid-cols-3 grid-rows-3" aria-hidden="true">
            @for ($i = 0; $i < 9; $i++)
                <span class="border-[0.5px] border-white/50"></span>
            @endfor
        </div>
        <span
            x-show="canMove && ! dragging"
            class="pointer-events-none absolute bottom-2 left-1/2 -translate-x-1/2 rounded-md bg-slate-900/75 px-2 py-1 text-[11px] font-medium whitespace-nowrap text-white"
        >
            Drag to position
        </span>
    </div>

    <div class="flex items-center gap-2 px-2.5 pb-2">
        @if ($zoomable)
            <label class="flex min-w-0 flex-1 items-center gap-2 text-[11.5px] font-medium text-slate-600 dark:text-slate-300">
                Zoom
                <input
                    type="range"
                    min="1"
                    max="3"
                    step="0.05"
                    :value="pos.zoom"
                    x-on:input="setZoom($event.target.value)"
                    class="min-w-0 flex-1 cursor-pointer accent-blue-600"
                />
            </label>
        @else
            <span class="flex-1"></span>
        @endif
        <button
            type="button"
            x-on:click="write(null)"
            :disabled="! placed"
            class="h-7 shrink-0 cursor-pointer rounded-md px-2 text-[11.5px] font-medium text-slate-600 hover:bg-slate-200/70 disabled:cursor-default disabled:opacity-40 dark:text-slate-300 dark:hover:bg-slate-700"
        >
            Reset
        </button>
    </div>
</div>
