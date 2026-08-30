<?php

namespace App\Services;

use App\Models\MediaDefault;

class MediaService
{
    /**
     * Resolve a stored relative path to a public URL. When the path is empty,
     * fall back to the admin-managed default for the given key, then to the
     * bundled SVG placeholder. The frontend never receives a null image URL.
     */
    public function url(?string $path, string $defaultKey): string
    {
        if (filled($path)) {
            return $this->toUrl($path);
        }

        return $this->defaultUrl($defaultKey);
    }

    /**
     * Public URL for the admin-managed default image of a key (bundled SVG if none set).
     */
    public function defaultUrl(string $defaultKey): string
    {
        $default = MediaDefault::query()->where('key', $defaultKey)->first();

        if ($default !== null && filled($default->image_path)) {
            return $this->toUrl($default->image_path);
        }

        return asset(MediaDefault::bundledPathFor($defaultKey));
    }

    /**
     * Convert a relative storage path (e.g. "media/products/burger.webp") into a
     * public URL. Paths may come from the public disk or the storage disk; both
     * are exposed via the "public/" web root.
     */
    private function toUrl(string $path): string
    {
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return asset($path);
    }
}
