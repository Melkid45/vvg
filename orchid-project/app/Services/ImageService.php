<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Orchid\Attachment\Models\Attachment;

class ImageService
{
    public function __construct(
        private readonly ImageManager $manager,
    ) {
    }

    public static function make(): self
    {
        $driver = extension_loaded('imagick')
            ? new ImagickDriver()
            : new GdDriver();

        return new self(new ImageManager($driver));
    }

    public function url(mixed $value, ?string $default = null): ?string
    {
        return $this->urls($value)[0] ?? $default;
    }

    /**
     * @return array<int, string>
     */
    public function urls(mixed $value): array
    {
        $items = $this->normalize($value);
        $urls = [];

        foreach ($items as $item) {
            $url = $this->resolveUrl($item);

            if ($url !== null) {
                $urls[] = $url;
            }
        }

        return array_values(array_unique($urls));
    }

    public function optimize(mixed $value, int $maxWidth = 1920, int $maxHeight = 1920): void
    {
        $attachments = Attachment::query()
            ->whereKey($this->attachmentIds($value))
            ->get();

        foreach ($attachments as $attachment) {
            $this->optimizeAttachment($attachment, $maxWidth, $maxHeight);
        }
    }

    private function optimizeAttachment(Attachment $attachment, int $maxWidth, int $maxHeight): void
    {
        if (! $attachment->isMime('image/*') || $attachment->isMime('image/svg+xml') || $attachment->isMime('image/gif')) {
            return;
        }

        $path = $attachment->physicalPath();

        if ($path === null) {
            return;
        }

        $disk = Storage::disk($attachment->disk);

        if (! $disk->exists($path)) {
            return;
        }

        $image = $this->manager->read($disk->get($path))
            ->scaleDown(width: $maxWidth, height: $maxHeight);

        $encoded = match ($attachment->extension) {
            'jpg', 'jpeg' => $image->encode(new JpegEncoder(82, progressive: true, strip: true)),
            'webp' => $image->encode(new WebpEncoder(82, strip: true)),
            'png' => $image->encode(new PngEncoder()),
            default => null,
        };

        if ($encoded === null) {
            return;
        }

        $binary = $encoded->toString();

        $disk->put($path, $binary);

        $attachment->forceFill([
            'size' => strlen($binary),
        ])->save();
    }

    /**
     * @return array<int, mixed>
     */
    private function normalize(mixed $value): array
    {
        if ($value instanceof Attachment) {
            return [$value];
        }

        if (is_string($value)) {
            $trimmed = trim($value);

            if ($trimmed === '') {
                return [];
            }

            if ($this->looksLikeJson($trimmed)) {
                $decoded = json_decode($trimmed, true);

                return is_array($decoded) ? Arr::flatten($decoded) : [$trimmed];
            }

            return [$trimmed];
        }

        if (is_array($value)) {
            return Arr::flatten($value);
        }

        if (is_int($value) || is_numeric($value)) {
            return [$value];
        }

        return [];
    }

    /**
     * @return array<int, int>
     */
    private function attachmentIds(mixed $value): array
    {
        return collect($this->normalize($value))
            ->filter(fn (mixed $item) => $item instanceof Attachment || is_numeric($item))
            ->map(fn (mixed $item) => (int) ($item instanceof Attachment ? $item->getKey() : $item))
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();
    }

    private function resolveUrl(mixed $item): ?string
    {
        if ($item instanceof Attachment) {
            return $item->url();
        }

        if (is_numeric($item)) {
            return Attachment::find((int) $item)?->url();
        }

        if (! is_string($item)) {
            return null;
        }

        if (filter_var($item, FILTER_VALIDATE_URL)) {
            return $item;
        }

        if (str_starts_with($item, '/')) {
            return url($item);
        }

        if (str_contains($item, '.')) {
            return asset(ltrim($item, '/'));
        }

        return null;
    }

    private function looksLikeJson(string $value): bool
    {
        return str_starts_with($value, '[') || str_starts_with($value, '{');
    }
}
