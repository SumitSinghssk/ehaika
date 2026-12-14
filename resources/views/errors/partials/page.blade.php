@php
    $inAdmin = request()->is('admin', 'admin/*');
    $primary ??= $inAdmin ? ['Back to dashboard', rescue(fn () => route('admin.dashboard'), url('/admin'), report: false)] : ['Back to home', url('/')];
    $secondary ??= $inAdmin ? null : ['Contact Us', rescue(fn () => route('contact'), url('/contact-us'), report: false)];
@endphp

@if ($inAdmin && rescue(fn () => auth('web')->check(), false, report: false) && in_array($code, [403, 404, 419, 429], true))
    {{-- Signed-in staff stay inside the admin: sidebar, search and a clear way back. --}}
    <x-admin :title="$title" :breadcrumb="[['label' => $title]]">
        <div class="mx-auto flex max-w-lg flex-col items-center py-16 text-center">
            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                <x-admin.icon :name="$code === 403 ? 'lock' : ($code === 404 ? 'search' : 'clock')" class="h-6 w-6" />
            </span>
            <p class="mt-5 text-xs font-semibold tracking-wider text-slate-400 uppercase">Error {{ $code }}</p>
            <h1 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">{{ $title }}</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">
                @if ($code === 403)
                    Your account doesn’t have permission for this screen. Ask an administrator to add it to your role in
                    <span class="font-medium text-slate-700 dark:text-slate-200">Roles &amp; permissions</span>.
                @else
                    {{ $text }}
                @endif
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                <x-admin.button variant="secondary" icon="arrow-left" x-on:click="history.length > 1 ? history.back() : (location.href = '{{ $primary[1] }}')">Go back</x-admin.button>
                <x-admin.button :href="$primary[1]" icon="dashboard">{{ $primary[0] }}</x-admin.button>
            </div>
        </div>
    </x-admin>
@else
<x-website
    :title="$title . ' · ' . rescue(fn () => \App\Helpers\Settings::appName(), config('app.name'), report: false)"
    :description="$text"
    :noindex="true"
>
    @include('errors.partials.panel', compact('code', 'title', 'text', 'primary', 'secondary') + ['links' => $links ?? false])
</x-website>
@endif
