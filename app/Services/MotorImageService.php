<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MotorImageService
{
    /**
     * Resize (when exceeding max dimension) and compress an uploaded motor photo to WebP.
     */
    public function storeAsWebp(
        UploadedFile $file,
        string $directory = 'motors',
        int $maxDimension = 1600,
        int $quality = 80,
        string $disk = 'public',
    ): string {
        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            $this->throwInvalidImage();
        }

        $imageInfo = @getimagesize($realPath);
        if ($imageInfo === false) {
            $this->throwInvalidImage();
        }

        [$srcWidth, $srcHeight, $imageType] = $imageInfo;
        if ($srcWidth <= 0 || $srcHeight <= 0 || $srcWidth > 6000 || $srcHeight > 6000) {
            $this->throwInvalidImage();
        }

        $source = $this->createGdImage($realPath, $imageType);
        if (! $source instanceof GdImage) {
            $this->throwInvalidImage();
        }

        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);

        imagepalettetotruecolor($source);
        imagealphablending($source, true);
        imagesavealpha($source, true);

        if ($srcWidth > $maxDimension || $srcHeight > $maxDimension) {
            $ratio = min($maxDimension / $srcWidth, $maxDimension / $srcHeight);
            $targetWidth = max(1, (int) round($srcWidth * $ratio));
            $targetHeight = max(1, (int) round($srcHeight * $ratio));

            $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
            if (! $canvas instanceof GdImage) {
                imagedestroy($source);
                $this->throwInvalidImage();
            }

            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $srcWidth, $srcHeight);
            imagedestroy($source);
            $working = $canvas;
        } else {
            $working = $source;
        }

        ob_start();
        $ok = imagewebp($working, null, $quality);
        $webpData = ob_get_clean();
        imagedestroy($working);

        if (! $ok || ! is_string($webpData) || $webpData === '') {
            $this->throwInvalidImage();
        }

        $path = trim($directory, '/').'/'.Str::ulid()->toBase32().'.webp';
        Storage::disk($disk)->put($path, $webpData);

        return $path;
    }

    /**
     * Decode image file to a GdImage and apply EXIF orientation for JPEGs when supported.
     */
    private function createGdImage(string $realPath, int $imageType): GdImage|false
    {
        $source = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($realPath),
            IMAGETYPE_PNG => @imagecreatefrompng($realPath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($realPath),
            default => @imagecreatefromstring((string) file_get_contents($realPath)),
        };

        if (! $source instanceof GdImage) {
            return false;
        }

        if ($imageType === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($realPath);
            $orientation = (int) ($exif['Orientation'] ?? 1);
            $angle = match ($orientation) {
                3 => 180,
                6 => -90,
                8 => 90,
                default => 0,
            };

            if ($angle !== 0) {
                $rotated = imagerotate($source, $angle, 0);
                if ($rotated instanceof GdImage) {
                    imagedestroy($source);
                    $source = $rotated;
                }
            }
        }

        return $source;
    }

    private function throwInvalidImage(): never
    {
        throw ValidationException::withMessages([
            'foto_utama' => ['File gambar tidak valid atau resolusi terlalu besar.'],
        ]);
    }
}
