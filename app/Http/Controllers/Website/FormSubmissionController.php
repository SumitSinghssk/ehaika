<?php

namespace App\Http\Controllers\Website;

use App\Enums\EnquiryStatus;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Support\EnquiryMailer;
use App\Support\PageForms;
use Illuminate\Http\Request;

class FormSubmissionController extends Controller
{
    public function store(Request $request)
    {
        $owner = PageForms::resolve((string) $request->input('_source'));
        $key = (string) $request->input('_form');
        $def = $owner ? PageForms::find($owner, $key) : null;

        abort_unless($owner && $def, 404);

        [$rules, $attributes] = PageForms::rules($def);
        $validated = $request->validate($rules, PageForms::messages(), $attributes);
        $data = PageForms::values($def, (array) ($validated['fields'] ?? []));
        $url = PageForms::urlFor($owner);

        $enquiry = Enquiry::create([
            'source' => 'website-form',
            'source_url' => $url,
            'status' => EnquiryStatus::NEW->value,
            'data' => $data,
        ]);

        $who = $data['name'] ?? $data['email'] ?? 'Someone';
        rescue(fn () => notify(
            'enquiry',
            'New form entry: '.$def['title'],
            "{$who} filled in “{$def['title']}” on {$owner->title}.",
            ['enquiry_id' => $enquiry->id],
            route('admin.enquiries.show', $enquiry),
        ), report: false);

        defer(fn () => EnquiryMailer::send($enquiry, $def['thanks']));

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'name' => $data['name'] ?? null, 'message' => $def['success']]);
        }

        return redirect()->to($url.'#form-'.$key)->with('form_sent', $key);
    }
}
