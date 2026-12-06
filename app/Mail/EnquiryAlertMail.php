<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Envelope;

class EnquiryAlertMail extends TemplateMail
{
    public function __construct(public Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        $email = $this->enquiry->field('email');

        return new Envelope(
            subject: $this->composed()['subject'],
            replyTo: $email ? [new Address($email, (string) $this->enquiry->field('name'))] : [],
        );
    }

    protected function templateKey(): string
    {
        return 'enquiry_alert';
    }

    protected function variables(): array
    {
        return EnquiryReceivedMail::variablesFor($this->enquiry);
    }

    protected function details(): array
    {
        $variables = $this->variables();

        return [
            'Name' => $variables['name'],
            'Email' => $variables['email'],
            'Company' => $variables['company'],
            'Phone' => $variables['phone'],
            'Topic' => $variables['enquiry_subject'],
            ...collect(EnquiryReceivedMail::extraAnswers($this->enquiry))->take(15)->all(),
            'Sent from' => $this->enquiry->source_url,
            'Reference' => $variables['reference'],
        ];
    }

    protected function actionUrl(): ?string
    {
        return route('admin.enquiries.show', $this->enquiry);
    }

    protected function quote(): ?array
    {
        return ['label' => 'Their message', 'text' => (string) $this->enquiry->field('message')];
    }
}
