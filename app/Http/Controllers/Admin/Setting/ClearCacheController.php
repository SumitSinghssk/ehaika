<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;

class ClearCacheController extends Controller
{
    public function __invoke(Request $request)
    {
        Gate::authorize('admin.settings.clear-cache');

        try {
            Artisan::call('cache:clear');
            Artisan::call('route:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('clear-compiled');

            // Rebuild straight away: compiled templates (so the first visitors don't wait) and the
            // settings cache (faster, and .env isn't re-read on every request).
            if (! app()->runningUnitTests()) {
                rescue(fn () => Artisan::call('view:cache'), report: false);
                rescue(fn () => Artisan::call('config:cache'), report: false);
            }

            return back()->with('success', 'Cache cleared. The site is ready and fast again.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to clear cache: '.$e->getMessage());
        }
    }
}
