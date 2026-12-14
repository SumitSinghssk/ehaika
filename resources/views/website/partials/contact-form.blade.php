@php
    $c = config('ethaika.contact');
    $from ??= 'contact';
    $subject ??= 'demo';
    $formTitle ??= $c['form_title'];
    $formText ??= $c['form_text'];
    $arrow = '<svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 8h11m-4.5-4.5L13.5 8 9 12.5"/></svg>';
@endphp

<div data-contact>
    @if (session('sent'))
        <div role="status" class="py-6 sm:py-10">
            <span class="grid size-14 place-items-center rounded-full bg-[#e7f6ec] text-[#15803d]">
                <svg class="size-6" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m3.5 8.5 3 3 6-7" />
                </svg>
            </span>
            <p class="mt-5 text-[0.8125rem] font-semibold tracking-[0.06em] text-[#15803d] uppercase">Message sent</p>
            <p class="mt-2 text-[clamp(1.375rem,2.4vw,2rem)] leading-tight font-semibold tracking-[-0.02em]">Thank you, {{ session('sent') }}.</p>
            <p class="text-soft mt-3">A member of the team will get back to you with practical next steps.</p>
        </div>
    @else
        <h3 class="text-[1.25rem] font-semibold tracking-[-0.02em] sm:text-[1.375rem]">{{ $formTitle }}</h3>
        <p class="text-soft mt-2">{{ $formText }}</p>
        <form method="POST" action="{{ route('contact.store') }}" class="mt-6 grid gap-5 sm:mt-8 sm:gap-6" novalidate data-ajax>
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
                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                        aria-describedby="d-name-e"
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
                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                        aria-describedby="d-email-e"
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
                        aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                        aria-describedby="d-phone-e"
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
                    aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                    aria-describedby="d-message-e"
                >
{{ old('message') }}</textarea
                >
                @error('message')
                    <p id="d-message-e" class="err">{{ $message }}</p>
                @enderror
            </div>
            <x-bot-protection />
            <p
                data-form-error
                role="alert"
                class="rounded-[12px] border border-[#f5c2c0] bg-[#fdecec] px-4 py-3 text-[0.9375rem] font-medium text-[#b42318]"
                hidden
            ></p>
            <div>
                <button type="submit" class="btn w-full disabled:cursor-wait disabled:opacity-70 sm:w-auto">
                    <span data-label>{{ $c['action'] }}</span>
                    <span data-sending hidden>Sending…</span>
                    {!! $arrow !!}
                </button>
            </div>
        </form>

        <template data-success>
            <div role="status" tabindex="-1" class="py-6 outline-none sm:py-10">
                <span class="grid size-14 place-items-center rounded-full bg-[#e7f6ec] text-[#15803d]">
                    <svg class="size-6" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m3.5 8.5 3 3 6-7" />
                    </svg>
                </span>
                <p class="mt-5 text-[0.8125rem] font-semibold tracking-[0.06em] text-[#15803d] uppercase">Message sent</p>
                <p class="mt-2 text-[clamp(1.375rem,2.4vw,2rem)] leading-tight font-semibold tracking-[-0.02em]" data-name></p>
                <p class="text-soft mt-3">A member of the team will get back to you with practical next steps.</p>
                <button type="button" data-again class="btn btn-line mt-7 w-full sm:w-auto">Send another message</button>
            </div>
        </template>
    @endif
</div>
