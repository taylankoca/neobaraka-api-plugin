<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Response;

/**
 * API yanıtlarını standardize etmek için kısa yardımcı.
 */
class ApiResponse
{
    public static function error($message, $code, $status = 400)
    {
        return Response::json(['error' => $message, 'code' => $code], $status);
    }

    public static function methodNotAllowed()
    {
        if (strtoupper((string) Request::method()) === 'OPTIONS') {
            return Response::make('', 204);
        }

        return self::error('Method not allowed', 'method_not_allowed', 405);
    }

    public static function unauthorized($body = null)
    {
        return Response::json($body ?: ['error' => 'Yetkisiz istek.', 'code' => 'unauthorized'], 401);
    }

    public static function notFound($what = 'Kaynak')
    {
        return self::error($what . ' bulunamadı.', 'not_found', 404);
    }

    public static function validation($message = 'Geçersiz veri.')
    {
        return self::error($message, 'validation_error', 422);
    }

    public static function readInput()
    {
        $input = Request::json()->all();
        if (empty($input)) {
            $input = Request::all();
        }
        return is_array($input) ? $input : [];
    }

    public static function decodeLabel($value)
    {
        $s = str_replace('+', ' ', (string) $value);
        for ($i = 0; $i < 2; $i++) {
            $next = rawurldecode($s);
            if ($next === $s) {
                break;
            }
            $s = $next;
        }
        return str_ireplace('%20', ' ', $s);
    }
}
