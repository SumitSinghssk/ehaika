@php
    $sent = session('form_sent') === $key;
    $id = fn (array $field) => 'pf-' . $key . '-' . $field['name'];
    $old = fn (array $field) => old('fields.' . $field['name']);
    $hasError = fn (array $field) => $errors->has('fields.' . $field['name']) || $errors->has('fields.' . $field['name'] . '.*');
    $errorFor = fn (array $field) => $errors->first('fields.' . $field['name']) ?: $errors->first('fields.' . $field['name'] . '.*');
    $arrow = '<svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 8h11m-4.5-4.5L13.5 8 9 12.5"/></svg>';
    $tick = '<span class="ps-form-done-icon" aria-hidden="true"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="m3.5 8.5 3 3 6-7" /></svg></span>';
@endphp

<div class="ps-form-body" id="form-{{ $key }}" data-contact>
    @if ($sent)
        <div role="status" class="ps-form-done">
            {!! $tick !!}
            <p class="ps-form-done-title">Sent</p>
            <p class="ps-form-done-text">{{ $def['success'] }}</p>
        </div>
    @else
        <form method="POST" action="{{ route('forms.submit') }}" class="ps-form-el" novalidate data-ajax data-validate>
            @csrf
            <input type="hidden" name="_source" value="{{ $source }}" />
            <input type="hidden" name="_form" value="{{ $key }}" />

            <div class="ps-form-grid">
                @foreach ($def['fields'] as $field)
                    @php
                        $fid = $id($field);
                        $value = $old($field);
                        $invalid = $hasError($field) ? 'true' : 'false';
                        $describedBy = trim(($field['help'] !== '' ? $fid . '-h ' : '') . $fid . '-e');
                        $name = 'fields[' . $field['name'] . ']';
                        $min = $field['min'];
                        $max = $field['max'];
                    @endphp

                    <div class="field ps-form-field ps-form-field--{{ $field['width'] }}" data-field-type="{{ $field['type'] }}">
                        @if ($field['type'] === 'checkbox')
                            <label class="ps-form-check" for="{{ $fid }}">
                                <input
                                    id="{{ $fid }}"
                                    type="checkbox"
                                    name="{{ $name }}"
                                    value="1"
                                    {{ $value ? 'checked' : '' }}
                                    {{ $field['required'] ? 'required' : '' }}
                                    aria-invalid="{{ $invalid }}"
                                    aria-describedby="{{ $describedBy }}"
                                />
                                <span>
                                    {{ $field['label'] }}
                                    @if ($field['required'])
                                        <span class="ps-form-req" aria-hidden="true">*</span>
                                    @endif
                                </span>
                            </label>
                        @elseif (in_array($field['type'], ['radio', 'checkboxes'], true))
                            <fieldset
                                class="ps-form-choices"
                                aria-describedby="{{ $describedBy }}"
                                data-required="{{ $field['required'] ? '1' : '0' }}"
                                data-label="{{ $field['label'] }}"
                            >
                                <legend>
                                    {{ $field['label'] }}
                                    @if ($field['required'])
                                        <span class="ps-form-req" aria-hidden="true">*</span>
                                    @endif
                                </legend>
                                @foreach ($field['options'] as $i => $option)
                                    @php
                                        $checked = $field['type'] === 'radio' ? (string) $value === $option : in_array($option, (array) $value, true);
                                    @endphp

                                    <label class="ps-form-check" for="{{ $fid }}-{{ $i }}">
                                        <input
                                            id="{{ $fid }}-{{ $i }}"
                                            type="{{ $field['type'] === 'radio' ? 'radio' : 'checkbox' }}"
                                            name="{{ $field['type'] === 'radio' ? $name : $name . '[]' }}"
                                            value="{{ $option }}"
                                            {{ $checked ? 'checked' : '' }}
                                            {{ $field['type'] === 'radio' && $field['required'] ? 'required' : '' }}
                                        />
                                        <span>{{ $option }}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                        @else
                            <label for="{{ $fid }}">
                                {{ $field['label'] }}
                                @if ($field['required'])
                                    <span class="ps-form-req" aria-hidden="true">*</span>
                                @endif
                            </label>
                            @if ($field['type'] === 'textarea')
                                <textarea
                                    id="{{ $fid }}"
                                    name="{{ $name }}"
                                    rows="5"
                                    placeholder="{{ $field['placeholder'] }}"
                                    {{ $field['required'] ? 'required' : '' }}
                                    minlength="{{ $min ? (int) $min : 0 }}"
                                    maxlength="{{ (int) min($max ?: 5000, 5000) }}"
                                    aria-invalid="{{ $invalid }}"
                                    aria-describedby="{{ $describedBy }}"
                                >
{{ $value }}</textarea
                                >
                            @elseif ($field['type'] === 'select')
                                <select
                                    id="{{ $fid }}"
                                    name="{{ $name }}"
                                    {{ $field['required'] ? 'required' : '' }}
                                    aria-invalid="{{ $invalid }}"
                                    aria-describedby="{{ $describedBy }}"
                                >
                                    <option value="">{{ $field['placeholder'] !== '' ? $field['placeholder'] : 'Choose…' }}</option>
                                    @foreach ($field['options'] as $option)
                                        <option value="{{ $option }}" {{ (string) $value === $option ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                </select>
                            @else
                                @php
                                    $inputType = $field['type'];
                                    $extra = match ($inputType) {
                                        'email' => ['autocomplete' => $field['role'] === 'email' ? 'email' : 'off', 'maxlength' => 190],
                                        'tel' => ['autocomplete' => 'tel', 'maxlength' => 40, 'pattern' => '[0-9+().\s\-]{6,40}'],
                                        'url' => ['maxlength' => 2048, 'inputmode' => 'url'],
                                        'number' => array_filter(['min' => $min, 'max' => $max, 'step' => 'any'], fn ($v) => $v !== null),
                                        'date' => [],
                                        default => array_filter(
                                            [
                                                'maxlength' => (int) min($max ?: 255, 1000),
                                                'minlength' => $min ? (int) $min : null,
                                                'autocomplete' => match ($field['role']) {
                                                    'name' => 'name',
                                                    'company' => 'organization',
                                                    default => null,
                                                },
                                            ],
                                            fn ($v) => $v !== null,
                                        ),
                                    };
                                @endphp

                                <input
                                    id="{{ $fid }}"
                                    type="{{ $inputType }}"
                                    name="{{ $name }}"
                                    value="{{ is_scalar($value) ? $value : '' }}"
                                    placeholder="{{ $field['placeholder'] }}"
                                    {{ $field['required'] ? 'required' : '' }}
                                    aria-invalid="{{ $invalid }}"
                                    aria-describedby="{{ $describedBy }}"
                                    {{ new \Illuminate\View\ComponentAttributeBag($extra) }}
                                />
                            @endif
                        @endif

                        @if ($field['help'] !== '')
                            <p class="ps-form-help" id="{{ $fid }}-h">{{ $field['help'] }}</p>
                        @endif

                        @if ($hasError($field))
                            <p class="err" id="{{ $fid }}-e">{{ $errorFor($field) }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <x-bot-protection />

            @if ($errors->has('form'))
                <p data-form-error role="alert" class="ps-form-alert">{{ $errors->first('form') }}</p>
            @else
                <p data-form-error role="alert" class="ps-form-alert" hidden></p>
            @endif

            <div class="ps-form-actions">
                <button type="submit" class="btn w-full disabled:cursor-wait disabled:opacity-70 sm:w-auto">
                    <span data-label>{{ $def['submit'] }}</span>
                    <span data-sending hidden>Sending…</span>
                    {!! $arrow !!}
                </button>
            </div>
        </form>

        <template data-success>
            <div role="status" tabindex="-1" class="ps-form-done outline-none">
                {!! $tick !!}
                <p class="ps-form-done-title">Sent</p>
                <p class="ps-form-done-text" data-success-text>{{ $def['success'] }}</p>
                <button type="button" data-again class="btn btn-line mt-6">Send another response</button>
            </div>
        </template>
    @endif
</div>
