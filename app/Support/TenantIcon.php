<?php

namespace App\Support;

use App\Models\Tenant;
use enshrined\svgSanitize\Sanitizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * A tenant's SVG icon, kept in the s3 disk (Backblaze B2). SVGs can carry scripts, so only a sanitised copy is stored.
 */
class TenantIcon
{
    public const DISK = 's3';

    /** A local cache, so serving an icon needs neither the bucket nor the database. */
    private const CACHE = 'file';

    /** Icons show at 72 px at most, so this stays sharp on 3x screens. */
    private const MAX_EMBEDDED_SIZE = 256;

    /**
     * The SVG without scripts, event handlers or remote references; null when it isn't a usable SVG.
     */
    public static function sanitize(string $svg): ?string
    {
        $sanitizer = new Sanitizer;
        $sanitizer->removeRemoteReferences(true);
        $sanitizer->minify(true);
        $clean = $sanitizer->sanitize($svg);

        return is_string($clean) && str_contains($clean, '<svg') ? self::shrinkEmbeddedImages($clean) : null;
    }

    /**
     * SVGs exported from design tools often wrap a large photo. Scaling it down keeps the icon the same size on
     * screen but makes it much lighter to load and draw. Without GD the SVG is kept as it is.
     */
    private static function shrinkEmbeddedImages(string $svg): string
    {
        if (! function_exists('imagecreatefromstring')) {
            return $svg;
        }

        return preg_replace_callback('#data:image/(png|jpe?g|webp);base64,([A-Za-z0-9+/=\s]+)#', function (array $match) {
            $image = @imagecreatefromstring((string) base64_decode(preg_replace('/\s+/', '', $match[2])));

            if (! $image || max(imagesx($image), imagesy($image)) <= self::MAX_EMBEDDED_SIZE) {
                return $match[0];
            }

            $scale = self::MAX_EMBEDDED_SIZE / max(imagesx($image), imagesy($image));
            $width = max(1, (int) round(imagesx($image) * $scale));
            $height = max(1, (int) round(imagesy($image) * $scale));

            // A true-colour canvas with transparency, so palette PNGs keep their see-through edges.
            $small = imagecreatetruecolor($width, $height);
            imagealphablending($small, false);
            imagesavealpha($small, true);
            imagefill($small, 0, 0, imagecolorallocatealpha($small, 0, 0, 0, 127));
            imagecopyresampled($small, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

            ob_start();
            imagepng($small, null, 9);

            return 'data:image/png;base64,'.base64_encode((string) ob_get_clean());
        }, $svg) ?? $svg;
    }

    public static function store(Tenant $tenant, UploadedFile $file): void
    {
        $svg = self::sanitize((string) $file->get()) ?? throw new \InvalidArgumentException('The icon is not a valid SVG.');
        $path = "tenants/{$tenant->id}/icon-".substr(sha1($svg), 0, 12).'.svg';

        Storage::disk(self::DISK)->put($path, $svg, ['ContentType' => 'image/svg+xml']);
        Cache::store(self::CACHE)->forever(self::cacheKey($path), $svg);

        $old = $tenant->icon_path;
        $tenant->forceFill(['icon_path' => $path])->save();

        if ($old && $old !== $path) {
            self::delete($old);
        }
    }

    public static function remove(Tenant $tenant): void
    {
        if ($tenant->icon_path) {
            self::delete($tenant->icon_path);
            $tenant->forceFill(['icon_path' => null])->save();
        }
    }

    /**
     * Read from the cache, so the bucket is only asked once per icon version.
     */
    public static function content(string $path): ?string
    {
        return Cache::store(self::CACHE)->rememberForever(self::cacheKey($path), fn () => Storage::disk(self::DISK)->get($path));
    }

    private static function delete(string $path): void
    {
        Storage::disk(self::DISK)->delete($path);
        Cache::store(self::CACHE)->forget(self::cacheKey($path));
    }

    private static function cacheKey(string $path): string
    {
        return 'tenant-icon:'.$path;
    }
}
