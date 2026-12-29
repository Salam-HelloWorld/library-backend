<?php

namespace App\Http\Controllers;

class MediaController extends Controller
{
    public function show(string $path)
    {
        $cleanPath = ltrim($path, '/');

        $isAllowed =
            str_starts_with($cleanPath, 'books/') ||
            str_starts_with($cleanPath, 'profiles/') ||
            str_starts_with($cleanPath, 'images/profiles/');

        if (str_contains($cleanPath, '..') || ! $isAllowed) {
            abort(404);
        }

        $storagePath = storage_path('app/public/' . $cleanPath);
        if (is_file($storagePath)) {
            return response()->file($storagePath, [
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        $publicPath = public_path($cleanPath);
        if (is_file($publicPath)) {
            return response()->file($publicPath, [
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }

        abort(404);
    }
}