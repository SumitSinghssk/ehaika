<?php

use App\Enums\CommonStatusEnum;
use App\Helpers\Settings;
use App\Mail\EnquiryAlertMail;
use App\Mail\EnquiryReceivedMail;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Setting;
use App\Support\BotCheck;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();
    $this->withoutDefer();
    Setting::updateOrCreate(['key' => 'basic_settings'], ['value' => ['emails' => ['team@example.com']]]);
    Settings::flush();
});

function demoFormDef(array $overrides = []): array
{
    return [
        'title' => 'Demo request',
        'submit' => 'Request demo',
        'success' => 'Thanks, we will be in touch within a day.',
        'thanks' => true,
        'fields' => [
            ['name' => 'f_name', 'label' => 'Full name', 'type' => 'text', 'role' => 'name', 'required' => true, 'placeholder' => '', 'help' => '', 'options' => [], 'width' => 'half', 'min' => '', 'max' => '120'],
            ['name' => 'f_email', 'label' => 'Work email', 'type' => 'email', 'role' => 'email', 'required' => true, 'placeholder' => '', 'help' => '', 'options' => [], 'width' => 'half', 'min' => '', 'max' => ''],
            ['name' => 'f_size', 'label' => 'Team size', 'type' => 'select', 'role' => 'other', 'required' => true, 'placeholder' => '', 'help' => 'Roughly is fine', 'options' => ['1–10', '11–50'], 'width' => 'half', 'min' => '', 'max' => ''],
            ['name' => 'f_topics', 'label' => 'Interested in', 'type' => 'checkboxes', 'role' => 'other', 'required' => false, 'placeholder' => '', 'help' => '', 'options' => ['Reports', 'Governance'], 'width' => 'full', 'min' => '', 'max' => ''],
            ['name' => 'f_msg', 'label' => 'Use case', 'type' => 'textarea', 'role' => 'message', 'required' => true, 'placeholder' => '', 'help' => '', 'options' => [], 'width' => 'full', 'min' => '10', 'max' => '2000'],
            ['name' => 'f_ok', 'label' => 'I agree to be contacted', 'type' => 'checkbox', 'role' => 'other', 'required' => true, 'placeholder' => '', 'help' => '', 'options' => [], 'width' => 'full', 'min' => '', 'max' => ''],
        ],
        ...$overrides,
    ];
}

function pageWithForm(array $def = [], string $status = 'active', string $key = 'k1'): Page
{
    $def = $def ?: demoFormDef();
    $mount = '<div class="ps-form-mount" data-form-key="'.$key.'" data-form-def="'.e(json_encode($def)).'"></div>';

    return Page::create([
        'title' => 'Book a demo',
        'slug' => 'book-a-demo',
        'content' => '<div class="ps-form ps-form--card"><h2 class="ps-heading">Talk to us</h2>'.$mount.'</div>',
        'status' => $status,
        'published_at' => now()->subMinute(),
    ]);
}

function formPayload(Page $page, array $fields = [], string $key = 'k1'): array
{
    return [
        '_source' => 'page:'.$page->id,
        '_form' => $key,
        BotCheck::STARTED => Crypt::encryptString((string) now()->subMinute()->getTimestampMs()),
        'fields' => [
            'f_name' => 'Priya Sharma',
            'f_email' => 'priya@example.com',
            'f_size' => '11–50',
            'f_topics' => ['Governance'],
            'f_msg' => 'We are testing an AI assistant before launch.',
            'f_ok' => '1',
            ...$fields,
        ],
    ];
}

it('renders the form from the page with its fields and protection', function () {
    $page = pageWithForm();

    $this->get(route('page.show', $page->slug))
        ->assertOk()
        ->assertSee('action="'.route('forms.submit').'"', false)
        ->assertSee('name="_source" value="page:'.$page->id.'"', false)
        ->assertSee('name="fields[f_email]"', false)
        ->assertSee('name="fields[f_topics][]"', false)
        ->assertSee('Roughly is fine')
        ->assertSee('Request demo')
        ->assertSee('name="_token"', false);
});

it('saves a valid entry to enquiries with the page link and emails both sides', function () {
    $page = pageWithForm();

    $this->postJson(route('forms.submit'), formPayload($page))
        ->assertOk()
        ->assertJson(['ok' => true, 'message' => 'Thanks, we will be in touch within a day.']);

    $enquiry = Enquiry::sole();

    expect($enquiry->source)->toBe('website-form')
        ->and($enquiry->source_url)->toBe(route('page.show', $page->slug))
        ->and($enquiry->field('name'))->toBe('Priya Sharma')
        ->and($enquiry->field('email'))->toBe('priya@example.com')
        ->and($enquiry->field('message'))->toBe('We are testing an AI assistant before launch.')
        ->and($enquiry->field('subject'))->toBe('Demo request')
        ->and($enquiry->data['form'])->toBe('Demo request')
        ->and($enquiry->data['Team size'])->toBe('11–50')
        ->and($enquiry->data['Interested in'])->toBe('Governance')
        ->and($enquiry->data['I agree to be contacted'])->toBe('Yes');

    Mail::assertSent(EnquiryReceivedMail::class, fn ($mail) => $mail->hasTo('priya@example.com'));
    Mail::assertSent(EnquiryAlertMail::class, fn ($mail) => $mail->hasTo('team@example.com'));
});

it('checks every answer on the server', function (array $fields, string $errorKey) {
    $page = pageWithForm();

    $this->postJson(route('forms.submit'), formPayload($page, $fields))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$errorKey]);

    expect(Enquiry::count())->toBe(0);
})->with([
    'missing name' => [['f_name' => ''], 'fields.f_name'],
    'bad email' => [['f_email' => 'not-an-email'], 'fields.f_email'],
    'choice not offered' => [['f_size' => '5000+'], 'fields.f_size'],
    'tick box not ticked' => [['f_ok' => null], 'fields.f_ok'],
    'message too short' => [['f_msg' => 'Hi'], 'fields.f_msg'],
    'unknown checkbox option' => [['f_topics' => ['Hacking']], 'fields.f_topics.0'],
    'name too long' => [['f_name' => str_repeat('a', 121)], 'fields.f_name'],
]);

it('uses the field label in error messages', function () {
    $page = pageWithForm();

    $this->postJson(route('forms.submit'), formPayload($page, ['f_email' => 'nope']))
        ->assertJsonPath('errors', fn ($errors) => str_contains($errors['fields.f_email'][0], 'Work email'));
});

it('ignores answers to questions the form does not have', function () {
    $page = pageWithForm();
    $payload = formPayload($page);
    $payload['fields']['f_injected'] = 'should not be stored';
    $payload['fields']['f_name'] = 'Priya';

    $this->postJson(route('forms.submit'), $payload)->assertOk();

    expect(json_encode(Enquiry::sole()->data))->not->toContain('should not be stored');
});

it('rejects unknown forms, unknown pages and unpublished pages', function () {
    $page = pageWithForm();
    $this->postJson(route('forms.submit'), formPayload($page, key: 'nope'))->assertNotFound();
    $this->postJson(route('forms.submit'), ['_source' => 'page:999', ...array_slice(formPayload($page), 1)])->assertNotFound();
    $this->postJson(route('forms.submit'), ['_source' => 'user:1', ...array_slice(formPayload($page), 1)])->assertNotFound();

    $page->update(['status' => CommonStatusEnum::INACTIVE->value]);
    $this->postJson(route('forms.submit'), formPayload($page))->assertNotFound();

    expect(Enquiry::count())->toBe(0);
});

it('does not email the visitor when the form has the thank-you turned off', function () {
    $page = pageWithForm(demoFormDef(['thanks' => false]));

    $this->postJson(route('forms.submit'), formPayload($page))->assertOk();

    Mail::assertNotSent(EnquiryReceivedMail::class);
    Mail::assertSent(EnquiryAlertMail::class);
});

it('works without JavaScript and shows the success message after redirect', function () {
    $page = pageWithForm();

    $this->post(route('forms.submit'), formPayload($page))
        ->assertRedirect(route('page.show', $page->slug).'#form-k1');

    $this->get(route('page.show', $page->slug))->assertSee('Thanks, we will be in touch within a day.');
});

it('shows contact details from settings in the contact details block', function () {
    Setting::updateOrCreate(['key' => 'basic_settings'], ['value' => [
        'emails' => ['hello@example.com'],
        'phones' => ['+91 98765 43210'],
        'social_links' => [['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/company/x']],
    ]]);
    Settings::flush();

    $page = Page::create([
        'title' => 'Contact',
        'slug' => 'reach-us',
        'content' => '<div class="ps-contactinfo ps-contactinfo--cards"><h2 class="ps-heading">Reach us</h2><div class="ps-contactinfo-mount" data-show="email,phone,social"></div></div>',
        'status' => 'active',
        'published_at' => now()->subMinute(),
    ]);

    $this->get(route('page.show', $page->slug))
        ->assertOk()
        ->assertSee('mailto:hello@example.com', false)
        ->assertSee('tel:+919876543210', false)
        ->assertSee('LinkedIn (opens in a new tab)', false);
});
