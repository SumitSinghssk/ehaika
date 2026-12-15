<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Sections;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/** Renders one designed section with the website's CSS, for the page builder's live preview. */
class SectionPreviewController extends Controller
{
    public function __invoke(Request $request)
    {
        abort_unless(Gate::any(['admin.pages.edit', 'admin.pages.create']), 403);

        $data = $request->validate([
            'key' => ['required', 'string', 'max:60'],
            'data' => ['nullable', 'array'],
        ]);

        $def = Sections::get($data['key']);
        abort_unless($def, 404);

        $html = Sections::preview(fn () => view($def['view'], [
            'd' => Sections::normalize($data['key'], $data['data'] ?? []),
            'n' => 1,
            'ctx' => ['preview' => true],
        ])->render());

        return response()
            ->view('admin.pages.section-preview', ['html' => $html])
            ->header('Cache-Control', 'no-store')
            ->header('X-Robots-Tag', 'noindex');
    }
}
