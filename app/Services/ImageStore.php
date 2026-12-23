<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Verkleinert Uploads und speichert sie als WebP im öffentlichen Speicher.
 * Durch das Neukodieren fallen EXIF-Daten wie GPS-Koordinaten weg.
 */
class ImageStore
{
    private const MAX_PIXELS = 60_000_000;

    /**
     * @return array{path: string, width: int, height: int}
     */
    public function store(UploadedFile $file, string $directory, int $maxEdge = 1920): array
    {
        return $this->write($this->read($file), $directory, $maxEdge);
    }

    /**
     * @return array{path: string, width: int, height: int, thumb_path: string}
     */
    public function storeWithThumbnail(UploadedFile $file, string $directory): array
    {
        $image = $this->read($file);
        $full = $this->write($image, $directory, 1920);
        $thumb = $this->write($image, $directory.'/thumbs', 800);

        return [...$full, 'thumb_path' => $thumb['path']];
    }

    /**
     * Vorschaubild für ein bereits gespeichertes Bild. Es landet im selben Ordner wie das Original.
     *
     * @return array{width: int, height: int, thumb_path: string}|null
     */
    public function thumbnailFor(string $path): ?array
    {
        $contents = Storage::disk('public')->get($path);
        $image = $contents ? @imagecreatefromstring($contents) : false;

        if ($image === false) {
            return null;
        }

        return [
            'width' => imagesx($image),
            'height' => imagesy($image),
            'thumb_path' => $this->write($image, dirname($path), 800)['path'],
        ];
    }

    public function delete(?string ...$paths): void
    {
        Storage::disk('public')->delete(array_values(array_filter($paths)));
    }

    private function read(UploadedFile $file): GdImage
    {
        $path = (string) $file->getRealPath();
        $size = @getimagesize($path);

        if ($size === false || $size[0] * $size[1] > self::MAX_PIXELS) {
            $this->fail('Das Bild konnte nicht gelesen werden oder ist zu groß.');
        }

        // GD braucht rund 5 Byte je Pixel, große Handyfotos sprengen sonst ein knappes Limit.
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($limit > 0 && $limit < 512 * 1024 * 1024) {
            @ini_set('memory_limit', '512M');
        }

        $image = @imagecreatefromstring((string) file_get_contents($path));

        if ($image === false) {
            $this->fail('Das Bild konnte nicht gelesen werden.');
        }

        return $this->orient($image, $path, $size[2]);
    }

    private function orient(GdImage $image, string $path, int $type): GdImage
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle === 0 ? $image : (imagerotate($image, $angle, 0) ?: $image);
    }

    /**
     * @return array{path: string, width: int, height: int}
     */
    private function write(GdImage $image, string $directory, int $maxEdge): array
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, $maxEdge / max($width, $height));
        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        ob_start();
        imagewebp($canvas, null, 82);
        $contents = (string) ob_get_clean();

        $path = $directory.'/'.Str::ulid().'.webp';
        Storage::disk('public')->put($path, $contents);

        return ['path' => $path, 'width' => $targetWidth, 'height' => $targetHeight];
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['image' => $message]);
    }
}
