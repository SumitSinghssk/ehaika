<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageForms
{
    public const TYPES = ['text', 'email', 'tel', 'textarea', 'number', 'url', 'date', 'select', 'radio', 'checkboxes', 'checkbox'];

    public const ROLES = ['other', 'name', 'email', 'phone', 'company', 'subject', 'message'];

    public const TYPE_LABELS = [
        'text' => 'Short text',
        'email' => 'Email',
        'tel' => 'Phone',
        'textarea' => 'Long text',
        'number' => 'Number',
        'url' => 'Website link',
        'date' => 'Date',
        'select' => 'Dropdown',
        'radio' => 'Choose one',
        'checkboxes' => 'Choose several',
        'checkbox' => 'Tick box',
    ];

    public const ROLE_LABELS = [
        'other' => 'Other answer',
        'name' => 'Name',
        'email' => 'Email',
        'phone' => 'Phone',
        'company' => 'Company',
        'subject' => 'Subject',
        'message' => 'Message',
    ];

    public const MOUNT = '~<div class="ps-form-mount" data-form-key="([a-zA-Z0-9]+)" data-form-def="([^"]*)"></div>~';

    public static function sourceFor(?Model $owner): ?string
    {
        return match (true) {
            $owner instanceof Page => 'page:'.$owner->getKey(),
            $owner instanceof Blog => 'blog:'.$owner->getKey(),
            default => null,
        };
    }

    public static function resolve(string $source): ?Model
    {
        if (! preg_match('/^(page|blog):(\d+)$/', $source, $m)) {
            return null;
        }

        $model = $m[1] === 'page' ? Page::class : Blog::class;

        return $model::query()->published()->find((int) $m[2]);
    }

    public static function urlFor(Model $owner): string
    {
        return $owner instanceof Blog ? $owner->url() : route('page.show', $owner->slug);
    }

    public static function find(Model $owner, string $key): ?array
    {
        if (! preg_match('/^[a-zA-Z0-9]+$/', $key)) {
            return null;
        }

        preg_match_all(self::MOUNT, (string) $owner->content, $matches, PREG_SET_ORDER);

        foreach ($matches as [, $found, $encoded]) {
            if ($found === $key) {
                return self::decode($encoded);
            }
        }

        return null;
    }

    public static function decode(string $encoded): ?array
    {
        $raw = json_decode(html_entity_decode($encoded, ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);

        if (! is_array($raw)) {
            return null;
        }

        $fields = collect($raw['fields'] ?? [])
            ->filter(fn ($field) => is_array($field) && preg_match('/^f_[a-zA-Z0-9]+$/', (string) ($field['name'] ?? '')) && trim((string) ($field['label'] ?? '')) !== '')
            ->unique('name')
            ->take(30)
            ->map(function (array $field) {
                $type = in_array($field['type'] ?? '', self::TYPES, true) ? $field['type'] : 'text';
                $options = in_array($type, ['select', 'radio', 'checkboxes'], true)
                    ? collect($field['options'] ?? [])->map(fn ($option) => Str::limit(trim((string) $option), 200, ''))->filter()->unique()->values()->all()
                    : [];

                return [
                    'name' => (string) $field['name'],
                    'label' => Str::limit(trim((string) $field['label']), 200, ''),
                    'type' => $type,
                    'role' => in_array($field['role'] ?? '', self::ROLES, true) ? $field['role'] : 'other',
                    'required' => (bool) ($field['required'] ?? false),
                    'placeholder' => Str::limit(trim((string) ($field['placeholder'] ?? '')), 200, ''),
                    'help' => Str::limit(trim((string) ($field['help'] ?? '')), 300, ''),
                    'options' => $options,
                    'width' => ($field['width'] ?? '') === 'half' ? 'half' : 'full',
                    'min' => is_numeric($field['min'] ?? null) ? (float) $field['min'] : null,
                    'max' => is_numeric($field['max'] ?? null) ? (float) $field['max'] : null,
                ];
            })
            ->filter(fn ($field) => ! in_array($field['type'], ['select', 'radio', 'checkboxes'], true) || $field['options'])
            ->values()
            ->all();

        if (! $fields) {
            return null;
        }

        return [
            'title' => Str::limit(trim((string) ($raw['title'] ?? '')), 120, '') ?: 'Website form',
            'submit' => Str::limit(trim((string) ($raw['submit'] ?? '')), 60, '') ?: 'Send',
            'success' => Str::limit(trim((string) ($raw['success'] ?? '')), 500, '') ?: 'Thank you! Your message has been sent.',
            'thanks' => (bool) ($raw['thanks'] ?? false),
            'fields' => $fields,
        ];
    }

    public static function rules(array $def): array
    {
        $rules = ['fields' => ['array']];
        $attributes = [];

        foreach ($def['fields'] as $field) {
            $key = 'fields.'.$field['name'];
            $attributes[$key] = $field['label'];
            $required = $field['required'] ? 'required' : 'nullable';
            [$min, $max] = [$field['min'], $field['max']];

            $rules[$key] = match ($field['type']) {
                'email' => [$required, 'string', 'email:rfc', 'max:190'],
                'tel' => [$required, 'string', 'max:40', 'regex:/^[0-9+().\s-]{6,40}$/'],
                'url' => [$required, 'string', 'url:http,https', 'max:2048'],
                'date' => [$required, 'date'],
                'number' => array_values(array_filter([$required, 'numeric', $min !== null ? 'min:'.$min : null, $max !== null ? 'max:'.$max : null])),
                'select', 'radio' => [$required, 'string', Rule::in($field['options'])],
                'checkboxes' => array_values(array_filter([$required, 'array', $field['required'] ? 'min:1' : null, 'max:'.count($field['options'])])),
                'checkbox' => $field['required'] ? ['accepted'] : ['nullable', 'in:1,on,yes,true'],
                'textarea' => array_values(array_filter([$required, 'string', $min ? 'min:'.(int) $min : null, 'max:'.(int) min($max ?: 5000, 5000)])),
                default => array_values(array_filter([$required, 'string', $min ? 'min:'.(int) $min : null, 'max:'.(int) min($max ?: 255, 1000)])),
            };

            if ($field['type'] === 'checkboxes') {
                $rules[$key.'.*'] = ['string', Rule::in($field['options'])];
                $attributes[$key.'.*'] = $field['label'];
            }
        }

        return [$rules, $attributes];
    }

    public static function messages(): array
    {
        return [
            'fields.*.regex' => 'Enter a phone number using digits, spaces and + ( ) - only.',
            'fields.*.accepted' => 'Please tick this box to continue.',
            'fields.*.in' => 'Please choose one of the options.',
            'fields.*.min' => 'Please choose at least one option.',
        ];
    }

    public static function values(array $def, array $input): array
    {
        $data = [];

        foreach ($def['fields'] as $field) {
            $raw = $input[$field['name']] ?? null;

            $value = match ($field['type']) {
                'checkbox' => in_array((string) $raw, ['1', 'on', 'yes', 'true'], true) ? 'Yes' : ($field['required'] ? 'Yes' : 'No'),
                'checkboxes' => implode(', ', array_values(array_intersect($field['options'], (array) $raw))),
                default => is_scalar($raw) ? trim((string) $raw) : '',
            };

            if ($value === '' || ($field['type'] === 'checkbox' && $value === 'No' && ! $field['required'])) {
                continue;
            }

            if ($field['role'] !== 'other' && ! array_key_exists($field['role'], $data)) {
                $data[$field['role']] = $value;

                continue;
            }

            $label = $field['label'];
            $unique = $label;
            for ($n = 2; array_key_exists($unique, $data) || in_array(Str::lower($unique), Enquiry::CONTACT_FIELDS, true); $n++) {
                $unique = "{$label} ({$n})";
            }
            $data[$unique] = $value;
        }

        return ['subject' => $data['subject'] ?? $def['title'], 'form' => $def['title'], ...$data];
    }
}
