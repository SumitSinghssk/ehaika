<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Support\SiteContact;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;

class EnquiryReceivedMail extends TemplateMail
{
    public function __construct(public Enquiry $enquiry) {}

    public static function variablesFor(Enquiry $enquiry): array
    {
        return [
            'name' => (string) $enquiry->field('name'),
            'email' => (string) $enquiry->field('email'),
            'enquiry_subject' => (string) ($enquiry->field('subject') ?? 'General enquiry'),
            'company' => (string) $enquiry->field('company'),
            'phone' => (string) $enquiry->field('phone'),
            'reference' => $enquiry->reference,
        ];
    }

    public function envelope(): Envelope
    {
        $replyTo = SiteContact::emails()->first();

        return new Envelope(
            subject: $this->composed()['subject'],
            replyTo: $replyTo ? [new Address($replyTo)] : [],
        );
    }

    protected function templateKey(): string
    {
        return 'enquiry_received';
    }

    protected function variables(): array
    {
        return self::variablesFor($this->enquiry);
    }

    protected function details(): array
    {
        $variables = $this->variables();

        return ['Topic' => $variables['enquiry_subject'], 'Reference' => $variables['reference']];
    }

    protected function quote(): ?array
    {
        return ['label' => 'Your message', 'text' => self::messageOrAnswers($this->enquiry)];
    }

    public static function extraAnswers(Enquiry $enquiry): array
    {
        return collect($enquiry->data ?? [])
            ->except([...Enquiry::CONTACT_FIELDS, 'form', 'ip', 'ip_address'])
            ->filter(fn ($value) => is_scalar($value) && trim((string) $value) !== '')
            ->map(fn ($value) => trim((string) $value))
            ->all();
    }

    public static function messageOrAnswers(Enquiry $enquiry): string
    {
        $message = (string) $enquiry->field('message');
        $extra = collect(self::extraAnswers($enquiry))->map(fn ($value, $label) => "{$label}: {$value}")->implode("\n");

        return trim($message."\n\n".$extra);
    }
}
