<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Health\SystemHealth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Throwable;

class SystemHealthController extends Controller
{
    public function index()
    {
        Gate::authorize('admin.system-health.view');

        $result = SystemHealth::forRequest()->run();

        return view('admin.system-health.index', [
            ...$result,
            'report' => SystemHealth::report($result),
        ]);
    }

    public function sizes()
    {
        Gate::authorize('admin.system-health.view');

        return response()->json(['folders' => SystemHealth::forRequest()->folderSizes()]);
    }

    public function mailCheck()
    {
        Gate::authorize('admin.system-health.view');

        $result = SystemHealth::forRequest()->testMailConnection();

        return response()->json($result, $result['ok'] ? 200 : 422);
    }

    public function storageLink()
    {
        Gate::authorize('admin.system-health.manage');

        $health = SystemHealth::forRequest();
        $failed = [];

        foreach (config('filesystems.links', []) as $link => $target) {
            if (file_exists($link) && realpath($link) !== realpath($target)) {
                return back()->with('error', 'public/'.basename($link).' is a normal folder, so it can\'t be replaced automatically. Move anything you need out of it, delete it, then try again.');
            }
        }

        try {
            Artisan::call('storage:link');
        } catch (Throwable $e) {
            return back()->with('error', 'Could not create the link: '.$e->getMessage());
        }

        foreach (config('filesystems.links', []) as $link => $target) {
            if ($health->storageLink($link, $target)['status'] !== SystemHealth::OK) {
                $failed[] = basename($link);
            }
        }

        return $failed === []
            ? back()->with('success', 'Storage link created. Uploaded files are now publicly reachable.')
            : back()->with('error', 'Your hosting doesn\'t allow the link. Uploaded images still show, because the website serves them itself; it is just a little slower. Your hosting support can enable symbolic links if you want the faster setup.');
    }

    public function retryFailed(Request $request)
    {
        Gate::authorize('admin.system-health.manage');

        $validated = $request->validate(['id' => ['required', 'string', 'max:100']]);

        Artisan::call('queue:retry', ['id' => [$validated['id']]]);

        return redirect()->to(route('admin.system-health.index').'#queue')
            ->with('success', $validated['id'] === 'all' ? 'All failed jobs were sent back to the queue.' : 'The job was sent back to the queue.');
    }

    public function deleteFailed(Request $request)
    {
        Gate::authorize('admin.system-health.manage');

        $validated = $request->validate(['id' => ['required', 'string', 'max:100']]);

        $validated['id'] === 'all'
            ? Artisan::call('queue:flush')
            : Artisan::call('queue:forget', ['id' => $validated['id']]);

        return redirect()->to(route('admin.system-health.index').'#queue')
            ->with('success', $validated['id'] === 'all' ? 'All failed jobs were deleted.' : 'The failed job was deleted.');
    }

    /** Names of migrations that haven't run yet (database updates waiting to be applied). */
    public static function pendingMigrations(): array
    {
        return rescue(function () {
            $migrator = app('migrator');
            if (! $migrator->repositoryExists()) {
                return ['(database not set up)'];
            }
            $files = $migrator->getMigrationFiles(array_merge([database_path('migrations')], $migrator->paths()));

            return array_values(array_diff(array_keys($files), $migrator->getRepository()->getRan()));
        }, [], report: false);
    }

    /** Apply waiting database updates: for hosts where there is no terminal to run "php artisan migrate". */
    public function migrate()
    {
        Gate::authorize('admin.system-health.manage');

        $pending = self::pendingMigrations();
        if ($pending === []) {
            return back()->with('success', 'The database is already up to date.');
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('view:clear');
            if (! app()->runningUnitTests()) {
                rescue(fn () => Artisan::call('view:cache'), report: false);
            }
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'The database update stopped: '.$e->getMessage().' Nothing after that step was changed. Make a backup and contact your developer.');
        }

        $left = count(self::pendingMigrations());

        return back()->with(
            $left ? 'error' : 'success',
            $left ? "Applied some updates, but {$left} could not run. Check Application logs." : count($pending).' database '.str('update')->plural(count($pending)).' applied.'
        );
    }

    /** Make the smaller AVIF/WebP copies phones use, for every image the website shows. */
    public function optimiseImages()
    {
        Gate::authorize('admin.system-health.manage');
        @set_time_limit(600);

        $images = app(\App\Support\ResponsiveImage::class);
        $made = 0;
        foreach ($images->missing(\App\Support\ResponsiveImage::allSiteImages()) as [$location, $path]) {
            $made += $images->generate($location, $path);
        }

        $left = count($images->missing(\App\Support\ResponsiveImage::allSiteImages()));

        return back()->with(
            $left ? 'error' : 'success',
            $left ? "Made {$made} image versions; {$left} image(s) could not be processed (check they are JPG, PNG or WebP)." : "Images optimised: {$made} smaller versions created for phones and tablets."
        );
    }

    /** Copy uploads from the old storage/app/public into public/storage. Originals are kept. */
    public function moveUploads()
    {
        Gate::authorize('admin.system-health.manage');
        @set_time_limit(600);

        $old = storage_path('app/public');
        $new = uploads_path();
        $copied = 0;
        $failed = 0;

        foreach (SystemHealth::uploadsToMove() as $relative) {
            $target = $new.'/'.$relative;
            if (! is_dir(dirname($target))) {
                @mkdir(dirname($target), 0755, true);
            }
            @copy($old.'/'.$relative, $target) ? $copied++ : $failed++;
        }

        return back()->with(
            $failed ? 'error' : 'success',
            $failed
                ? "Moved {$copied} files; {$failed} could not be copied. Check the public folder can be written to."
                : "{$copied} uploaded ".str('file')->plural($copied).' moved to public/storage. The originals were kept in storage/app/public; you can delete them once the site looks right.'
        );
    }
}
