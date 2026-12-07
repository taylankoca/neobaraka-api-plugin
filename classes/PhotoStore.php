<?php namespace Livstag\Neobaraka\Classes;

use Livstag\Neobaraka\Models\Photo;

class PhotoStore
{
    public static function directory($subdir = 'neobaraka-photos')
    {
        $dir = storage_path('app/uploads/public/' . $subdir);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        return $dir;
    }

    public static function saveFromDataUrl($dataUrl, $subdir = 'neobaraka-photos', $maxBytes = null)
    {
        $max = $maxBytes !== null ? $maxBytes : (int) (2.5 * 1024 * 1024);
        if (!preg_match('#^data:([a-z0-9.+/-]+)(?:;[^,]*)?;base64,(.+)$#i', (string) $dataUrl, $m)) {
            return null;
        }

        $mime = strtolower($m[1]);
        $map = $subdir === 'neobaraka-attachments' ? self::attachmentMimes() : [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($map[$mime])) {
            return null;
        }

        $raw = base64_decode($m[2], true);
        if ($raw === false || strlen($raw) < 32 || strlen($raw) > $max) {
            return null;
        }

        $ext = $map[$mime];
        $filename = bin2hex(random_bytes(12)) . '.' . $ext;
        $path = self::directory($subdir) . DIRECTORY_SEPARATOR . $filename;
        if (file_put_contents($path, $raw) === false) {
            return null;
        }
        @chmod($path, 0666);

        return ['filename' => $filename, 'mime' => $mime];
    }

    public static function attachmentMimes()
    {
        return [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
            'application/pdf' => 'pdf',
            'text/plain' => 'txt',
            'application/zip' => 'zip',
            'application/x-zip-compressed' => 'zip',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'application/vnd.ms-excel' => 'xls',
        ];
    }

    public static function absolutePath(Photo $photo)
    {
        return self::directory() . DIRECTORY_SEPARATOR . $photo->filename;
    }

    public static function attachmentPath($filename)
    {
        return self::directory('neobaraka-attachments') . DIRECTORY_SEPARATOR . $filename;
    }

    /**
     * Square, center-cropped JPEG thumbnail for avatars and attachment chips.
     * Cached on disk; returns the cached file path or null when it cannot be made.
     */
    public static function thumbnail($srcPath, $cacheKey, $width)
    {
        $steps = [48, 96, 192, 384];
        $size = 96;
        foreach ($steps as $step) {
            if ((int) $width <= $step) {
                $size = $step;
                break;
            }
            $size = $step;
        }

        $dir = storage_path('app/neobaraka-thumbs');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $cache = $dir . DIRECTORY_SEPARATOR . preg_replace('/[^a-z0-9_-]/i', '', $cacheKey) . '-' . $size . '.jpg';
        if (is_file($cache)) {
            return $cache;
        }

        if (!function_exists('imagecreatefromstring') || !is_file($srcPath)) {
            return null;
        }
        $raw = @file_get_contents($srcPath);
        if ($raw === false) {
            return null;
        }
        $info = @getimagesizefromstring($raw);
        if (!$info || ($info[0] * $info[1]) > 12000000) {
            return null;
        }
        $src = @imagecreatefromstring($raw);
        unset($raw);
        if (!$src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);
        $sx = (int) floor(($w - $side) / 2);
        $sy = (int) floor(($h - $side) / 2);

        $dst = imagecreatetruecolor($size, $size);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, $sx, $sy, $size, $size, $side, $side);
        imagedestroy($src);

        $ok = @imagejpeg($dst, $cache, 82);
        imagedestroy($dst);
        if (!$ok) {
            @unlink($cache);
            return null;
        }
        @chmod($cache, 0664);
        return $cache;
    }

    public static function deleteAttachmentFile($filename)
    {
        $path = self::attachmentPath($filename);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    public static function deleteFile(Photo $photo)
    {
        $path = self::absolutePath($photo);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
