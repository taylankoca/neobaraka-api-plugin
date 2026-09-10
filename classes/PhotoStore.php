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

    public static function saveFromDataUrl($dataUrl, $subdir = 'neobaraka-photos')
    {
        if (!preg_match('#^data:(image/(jpeg|png|webp));base64,(.+)$#i', (string) $dataUrl, $m)) {
            return null;
        }

        $mime = strtolower($m[1]);
        $raw = base64_decode($m[3], true);
        if ($raw === false || strlen($raw) < 32 || strlen($raw) > 2.5 * 1024 * 1024) {
            return null;
        }

        $ext = $m[2] === 'jpeg' ? 'jpg' : strtolower($m[2]);
        $filename = bin2hex(random_bytes(12)) . '.' . $ext;
        $path = self::directory($subdir) . DIRECTORY_SEPARATOR . $filename;
        if (file_put_contents($path, $raw) === false) {
            return null;
        }
        @chmod($path, 0666);

        return ['filename' => $filename, 'mime' => $mime];
    }

    public static function absolutePath(Photo $photo)
    {
        return self::directory() . DIRECTORY_SEPARATOR . $photo->filename;
    }

    public static function attachmentPath($filename)
    {
        return self::directory('neobaraka-attachments') . DIRECTORY_SEPARATOR . $filename;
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
