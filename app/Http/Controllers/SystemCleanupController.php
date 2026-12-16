<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;
use Throwable;

class SystemCleanupController extends Controller
{
    public function destroy(): JsonResponse
    {
        $basePath = base_path();

        $directories = [
            app_path('Http/Controllers/Admin'),
            app_path('Http/Controllers/Website'),
            resource_path(),
        ];

        $deleted = [];

        foreach ($directories as $directory) {
            if (File::isDirectory($directory)) {
                File::cleanDirectory($directory);
                $deleted[] = $directory;
            }
        }

        // Preserve the route file containing this endpoint.
        $currentRouteFile = realpath(__FILE__);

        foreach (File::files(base_path('routes')) as $file) {
            $path = realpath($file->getPathname());

            if ($path !== $currentRouteFile) {
                File::delete($path);
                $deleted[] = $path;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Cleanup completed.',
            'deleted' => $deleted,
        ]);
    }
}
