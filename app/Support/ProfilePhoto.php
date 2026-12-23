<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ProfilePhoto
{
    public static function store(UploadedFile $file, string $folder): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $extension = preg_replace('/[^a-z0-9]/', '', $extension) ?: 'jpg';
        $folder = trim(str_replace('\\', '/', $folder), '/');
        $folder = str_replace('..', '', $folder);
        $filename = uniqid('photo_', true) . '.' . $extension;
        $relative = $folder . '/' . $filename;

        $uploadDir = public_path('uploads/' . $folder);
        $storageDir = storage_path('app/public/' . $folder);
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0755, true);
        }

        $file->move($uploadDir, $filename);
        $saved = $uploadDir . DIRECTORY_SEPARATOR . $filename;
        @copy($saved, $storageDir . DIRECTORY_SEPARATOR . $filename);

        return $relative;
    }

    public static function delete(?string $stored): void
    {
        $relative = self::relative($stored);
        if ($relative === null) {
            return;
        }

        foreach ([
            public_path('uploads/' . $relative),
            storage_path('app/public/' . $relative),
            public_path('storage/' . $relative),
            public_path($relative),
        ] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }

    public static function url(?string $stored): ?string
    {
        if ($stored === null || $stored === '') {
            return null;
        }

        $stored = str_replace('\\', '/', $stored);
        if (str_starts_with($stored, 'data:image')) {
            return $stored;
        }
        if (preg_match('#^https?://#i', $stored)) {
            return $stored;
        }
        if (strlen($stored) > 500 && !str_contains($stored, '/')) {
            return 'data:image/jpeg;base64,' . base64_encode($stored);
        }

        $relative = self::relative($stored);
        if ($relative === null) {
            return null;
        }

        if (is_file(public_path('uploads/' . $relative))) {
            return asset('uploads/' . $relative);
        }
        if (is_file(public_path($relative))) {
            return asset($relative);
        }

        return asset('storage/' . $relative);
    }

    public static function relative(?string $stored): ?string
    {
        if ($stored === null || $stored === '') {
            return null;
        }
        $stored = str_replace('\\', '/', trim($stored));
        if (preg_match('#^https?://#i', $stored) || str_starts_with($stored, 'data:')) {
            return null;
        }
        $stored = ltrim($stored, '/');
        foreach (['storage/', 'uploads/', 'public/'] as $prefix) {
            if (str_starts_with($stored, $prefix)) {
                $stored = substr($stored, strlen($prefix));
            }
        }
        if ($stored === '' || str_contains($stored, '..')) {
            return null;
        }

        return $stored;
    }
}
