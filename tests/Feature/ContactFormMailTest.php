<?php

use App\Helpers\Settings;
use App\Mail\EnquiryAlertMail;
use App\Mail\EnquiryReceivedMail;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Models\User;
use App\Support\BotCheck;
use App\Support\EmailTemplates;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();
    $this->withoutDefer();
});

function contactPayload(array $overrides = []): array
{
    return [
        'name' => 'Priya Sharma',
        'email' => 'priya@example.com',
        'company' => 'Acme',
        'subject' => 'demo',
        'message' => "We want to test our assistant.\nCan you help?",
        BotCheck::STARTED => Crypt::encryptString((string) now()->subMinute()->getTimestampMs()),
        ...$overrides,
    ];
}

function siteEmails(array $emails): void
{
    Setting::updateOrCreate(['key' => 'basic_settings'], ['value' => ['emails' => $emails]]);
    Settings::flush();
}

it('emails the visitor a thank-you and the team an alert', function () {
    siteEmails(['team@example.com']);

    $this->postJson(route('contact.store'), contactPayload())->assertOk()->assertJson(['ok' => true]);

    $enquiry = Enquiry::firstOrFail();

    Mail::assertSent(EnquiryReceivedMail::class, fn ($mail) => $mail->hasTo('priya@example.com') && $mail->enquiry->is($enquiry));
    Mail::assertSent(EnquiryAlertMail::class, fn ($mail) => $mail->hasTo('team@example.com') && $mail->hasReplyTo('priya@example.com'));
});

it('puts the visitor message and reference in both emails', function () {
    siteEmails(['team@example.com']);
    $this->postJson(route('contact.store'), contactPayload())->assertOk();
    $enquiry = Enquiry::firstOrFail();

    $thanks = (new EnquiryReceivedMail($enquiry))->render();
    expect($thanks)->toContain('Thanks for getting in touch')
        ->toContain('We want to test our assistant.')
        ->toContain($enquiry->reference);

    $alert = (new EnquiryAlertMail($enquiry))->render();
    expect($alert)->toContain('Priya Sharma')
        ->toContain('Acme')
        ->toContain(route('admin.enquiries.show', $enquiry));
});

it('alerts admins who can see enquiries when no site email is set', function () {
    $role = Role::findOrCreate('editor', 'web');
    $role->givePermissionTo(Permission::findOrCreate('admin.enquiries.view', 'web'));
    $admin = tap(User::factory()->create(['email' => 'admin@example.com']))->assignRole($role);
    User::factory()->create(['email' => 'nobody@example.com']);

    $this->postJson(route('contact.store'), contactPayload())->assertOk();

    Mail::assertSent(EnquiryAlertMail::class, fn ($mail) => $mail->hasTo($admin->email) && ! $mail->hasTo('nobody@example.com'));
});

it('does not send an email that is switched off in email templates', function () {
    siteEmails(['team@example.com']);
    EmailTemplates::save('enquiry_received', EmailTemplates::values('enquiry_received'), false, null);

    $this->postJson(route('contact.store'), contactPayload())->assertOk();

    Mail::assertNotSent(EnquiryReceivedMail::class);
    Mail::assertSent(EnquiryAlertMail::class);
});

it('shows both contact emails under a Contact form group with a working preview', function () {
    expect(EmailTemplates::GROUPS)->toHaveKey('contact');

    foreach (['enquiry_received', 'enquiry_alert'] as $key) {
        $preview = EmailTemplates::preview($key);
        $html = view($preview['view'], $preview['data'])->render();

        expect(EmailTemplates::definition($key)['group'])->toBe('contact')
            ->and($html)->toContain('Could you show us how Ethaika would fit?');
    }
});
