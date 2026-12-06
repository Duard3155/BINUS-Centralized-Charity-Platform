<?php

namespace App\Support;

class ImageUrl
{
    /**
     * Find the public URL of an image saved in the database.
     *
     * 1. Uploaded files:  public/storage/{path}  (needs php artisan storage:link)
     * 2. Bundled images:  public/images/{path}
     *
     * Returns null when the path is empty or the file does not exist,
     * so the views can show the "no image" icon instead.
     */
    public static function for(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (file_exists(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }

        if (file_exists(public_path('images/' . $path))) {
            return asset('images/' . $path);
        }

        return null;
    }
}
