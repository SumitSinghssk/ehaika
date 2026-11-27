@php
    $c = config('ethaika.contact');
    $from ??= 'contact';
    $subject ??= 'demo';
    $arrow = '<svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 8h11m-4.5-4.5L13.5 8 9 12.5"/></svg>';
@endphp

<div data-contact>
    @if (session('sent'))
        <div role="status" class="py-10">
            <span class="bg-accent grid size-12 place-items-center rounded-full text-white">
                <svg class="size-5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m3.5 8.5 3 3 6-7" />
                </svg>
            </span>
            <p class="t-head mt-6">Thank you, {{ session('sent') }}.</p>
            <p class="text-soft mt-4">A member of the team will get back to you with practical next steps.</p>
        </div>
    @else
        <h3 class="text-[1.375rem] font-semibold tracking-[-0.02em]">{{ $c['form_title'] }}</h3>
        <p class="text-soft mt-2">{{ $c['form_text'] }}</p>
        <form method="POST" action="{{ route('contact.store') }}" class="mt-8 grid gap-6" novalidate data-ajax>
            @csrf
            <input type="hidden" name="_from" value="{{ $from }}" />
            <div class="grid gap-6 sm:grid-cols-2">
                <div class="field">
                    <label for="d-name">Name</label>
                    <input
                        id="d-name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                        maxlength="120"
                        BBo2ldulEXwHF5SmGTxeNvG7LvS2ngnh2zSm8A5ilShCHNt59hM5FMhThnrzrmU1B
                    />
                    @error('name')
                        <p id="d-name-e" class="err">{{ $message }}</p>
                    @enderror
                </div>
                <div class="field">
                    <label for="d-email">Work email</label>
                    <input
                        id="d-email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                        maxlength="190"
                        BLg0r0X2sRB9EaqXbDkEvkaouL3K0PGeDzyRCtvtHLjGj9N2yygIZuJBdN982uzCB
                    />
                    @error('email')
                        <p id="d-email-e" class="err">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="grid gap-6 sm:grid-cols-2">
                <div class="field">
                    <label for="d-company">
                        Company
                        <span class="text-soft font-normal">(optional)</span>
                    </label>
                    <input id="d-company" name="company" type="text" value="{{ old('company') }}" autocomplete="organization" maxlength="160" />
                </div>
                <div class="field">
                    <label for="d-phone">
                        Phone
                        <span class="text-soft font-normal">(optional)</span>
                    </label>
                    <input
                        id="d-phone"
                        name="phone"
                        type="tel"
                        value="{{ old('phone') }}"
                        autocomplete="tel"
                        maxlength="40"
                        BpzdisGK0vgVYIhsP7vzenEEIf0BYUAJ0C6I8kuwX7TdvcEUYvhiSdFlWLOH1r2GB
                    />
                    @error('phone')
                        <p id="d-phone-e" class="err">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="field">
                <label for="d-subject">Topic</label>
                <select id="d-subject" name="subject">
                    @foreach (\App\Http\Controllers\Website\ContactController::SUBJECTS as $key => $label)
                        <option value="{{ $key }}" @selected(old('subject', $subject) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="d-message">Message</label>
                <textarea
                    id="d-message"
                    name="message"
                    rows="4"
                    required
                    maxlength="5000"
                    BGXAWwFq16PR3bAdwKSa9C3WHuGG9qfeQsqoKwVXjy1EzRtlfiuguMt9ULSrf2rqB
                >
{{ old('message') }}</textarea
                >
                @error('message')
                    <p id="d-message-e" class="err">{{ $message }}</p>
                @enderror
            </div>
            <x-bot-protection />
            <p data-form-error role="alert" class="rounded-[12px] bg-[#fdecec] px-4 py-3 text-[0.9375rem] font-medium text-[#b42318]" hidden></p>
            <div>
                <button type="submit" class="btn w-full disabled:cursor-wait disabled:opacity-70 sm:w-auto">
                    <span data-label>{{ $c['action'] }}</span>
                    <span data-sending hidden>Sending…</span>
                    {!! $arrow !!}
                </button>
            </div>
        </form>

        <template data-success>
            <div role="status" tabindex="-1" class="py-10 outline-none">
                <span class="bg-accent grid size-12 place-items-center rounded-full text-white">
                    <svg class="size-5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m3.5 8.5 3 3 6-7" />
                    </svg>
                </span>
                <p class="t-head mt-6">
                    Thank you,
                    <span data-name></span>
                    .
                </p>
                <p class="text-soft mt-4">A member of the team will get back to you with practical next steps.</p>
                <button type="button" data-again class="btn btn-line mt-8">Send another message</button>
            </div>
        </template>
    @endif
</div>
