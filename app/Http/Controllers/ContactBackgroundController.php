<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ContactBackgroundController extends Controller
{
    public function __invoke(): BinaryFileResponse|RedirectResponse
    {
        $path = SiteSetting::current()->contact_background_path;

        if (blank($path)) {
            return redirect()->away('https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1600&q=80', 302, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
        }

        if (str_starts_with((string) $path, 'http://') || str_starts_with((string) $path, 'https://')) {
            return redirect()->away((string) $path, 302, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
        }

        $normalizedPath = str_replace('\\', '/', trim((string) $path));
        $normalizedPath = ltrim($normalizedPath, '/');

        foreach (['storage/', 'public/', 'app/public/'] as $prefix) {
            if (str_starts_with($normalizedPath, $prefix)) {
                $normalizedPath = substr($normalizedPath, strlen($prefix));
            }
        }

        $candidatePaths = [];

        if (Storage::disk('public')->exists($normalizedPath)) {
            $candidatePaths[] = Storage::disk('public')->path($normalizedPath);
        }

        $publicStoragePath = public_path('storage/'.$normalizedPath);
        if (is_file($publicStoragePath)) {
            $candidatePaths[] = $publicStoragePath;
        }

        $publicPath = public_path($normalizedPath);
        if (is_file($publicPath)) {
            $candidatePaths[] = $publicPath;
        }

        $absolutePath = $candidatePaths[0] ?? null;

        if (! $absolutePath || ! is_file($absolutePath)) {
            return redirect()->away('https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1600&q=80', 302, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
        }

        return response()->file($absolutePath, [
            'Content-Type' => mime_content_type($absolutePath) ?: 'application/octet-stream',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
