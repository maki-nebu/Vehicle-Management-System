<?php

namespace App\Http\Controllers;

use App\Support\ProfilePhoto;

class ProfileMediaController extends Controller
{
    public function show(string $path)
    {
        $relative = ProfilePhoto::relative($path);
        if ($relative === null || !preg_match('/\.(jpe?g|png|gif|webp|bmp|svg)$/i', $relative)) {
            abort(404);
        }

        foreach ([
            public_path('uploads/' . $relative),
            storage_path('app/public/' . $relative),
            public_path('storage/' . $relative),
            public_path($relative),
        ] as $file) {
            if (is_file($file)) {
                return response()->file($file, [
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        }

        abort(404);
    }
}
