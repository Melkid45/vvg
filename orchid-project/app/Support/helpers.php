<?php

use App\Services\ImageService;

if (! function_exists('image_url')) {
    function image_url(mixed $value, ?string $default = null): ?string
    {
        return app(ImageService::class)->url($value, $default);
    }
}

if (! function_exists('image_urls')) {
    /**
     * @return array<int, string>
     */
    function image_urls(mixed $value): array
    {
        return app(ImageService::class)->urls($value);
    }
}
