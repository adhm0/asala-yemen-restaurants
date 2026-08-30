<?php

namespace App\Models\Concerns;

use App\Services\MediaService;

trait HasMediaDefaults
{
    /**
     * Resolve an image attribute to a public URL, falling back to the default
     * for the given media key when the stored path is empty.
     */
    public function mediaUrl(string $attribute, string $defaultKey): string
    {
        return $this->mediaUrlFromPath($this->{$attribute}, $defaultKey);
    }

    /**
     * Resolve a raw stored path (possibly from a relation) to a public URL,
     * falling back to the default for the given media key when empty.
     */
    public function mediaUrlFromPath(?string $path, string $defaultKey): string
    {
        return app(MediaService::class)->url($path, $defaultKey);
    }

    /**
     * Public URL for the default image of a media key (bundled SVG if none set).
     */
    public function mediaDefaultUrl(string $defaultKey): string
    {
        return app(MediaService::class)->defaultUrl($defaultKey);
    }
}
