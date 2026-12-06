<?php

namespace App\Support;

use App\Mail\EnquiryAlertMail;
use App\Mail\EnquiryReceivedMail;
use App\Models\Enquiry;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class EnquiryMailer
{
    public static function send(Enquiry $enquiry, bool $thankVisitor = true): void
    {
        $email = $enquiry->field('email');

        if ($thankVisitor && EmailTemplates::enabled('enquiry_received') && $email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            rescue(fn () => Mail::to($email, $enquiry->field('name'))->send(new EnquiryReceivedMail($enquiry)));
        }

        if (! EmailTemplates::enabled('enquiry_alert')) {
            return;
        }

        $team = SiteContact::emails();

        if ($team->isEmpty()) {
            $team = User::query()->get()
                ->filter(fn (User $user) => filled($user->email) && $user->can('admin.enquiries.view'))
                ->pluck('email')
                ->unique()
                ->values();
        }

        if ($team->isNotEmpty()) {
            rescue(fn () => Mail::to($team->all())->send(new EnquiryAlertMail($enquiry)));
        }
    }
}
