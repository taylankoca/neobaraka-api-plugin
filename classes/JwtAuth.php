<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Request;
use Livstag\Neobaraka\Models\User;

/**
 * Durumsuz JWT (HS256) üretimi, doğrulaması ve blacklist yönetimi.
 *
 * Token formatı standart JWT: base64url(header).base64url(payload).base64url(signature)
 * Payload alanları: sub (user id), iat, exp, jti.
 * Logout sırasında jti değeri cache'e yazılarak kalan TTL süresince geçersizleştirilir.
 */
class JwtAuth
{
    const TOKEN_TTL = 3600 * 24 * 3;

    public static function issue($userId)
    {
        $issuedAt = time();
        $expiresAt = $issuedAt + self::TOKEN_TTL;

        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $payload = [
            'sub' => (int) $userId,
            'iat' => $issuedAt,
            'exp' => $expiresAt,
            'jti' => bin2hex(random_bytes(16)),
        ];

        $headerEncoded = self::base64UrlEncode(json_encode($header));
        $payloadEncoded = self::base64UrlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', $headerEncoded . '.' . $payloadEncoded, self::signingKey(), true);

        return [
            'token' => $headerEncoded . '.' . $payloadEncoded . '.' . self::base64UrlEncode($signature),
            'expires_in' => self::TOKEN_TTL,
            'expires_at' => $expiresAt,
        ];
    }

    /**
     * Gelen HTTP isteğini authorize eder.
     *
     * @return array ['ok' => bool, 'payload' => array|null, 'user' => User|null, 'body' => array|null]
     */
    public static function authenticate()
    {
        $token = self::extractBearerToken();
        if (!$token) {
            return self::failure('Yetkisiz istek.', 'unauthorized');
        }

        $payload = self::decode($token);
        if (!$payload) {
            return self::failure('Geçersiz veya süresi dolmuş token.', 'unauthorized');
        }

        $user = User::find((int) $payload['sub']);
        if (!$user) {
            return self::failure('Kullanıcı bulunamadı.', 'unauthorized');
        }

        if (self::isProtectedMutation()) {
            if (!$user->hasVerifiedEmail()) {
                return self::failure('E-posta adresini doğrulaman gerekiyor.', 'email_unverified', 403);
            }
            $uid = (int) $user->id;
            $reaction = ('/' . ltrim((string) Request::path(), '/')) === '/api/v1/chat/react';
            if (!$reaction && RateLimit::tooMany('write:' . $uid, 40, 3600)) {
                return self::failure('Çok sık yazıyorsun. Biraz sonra dene.', 'rate_limited', 429);
            }
            if ($reaction && RateLimit::tooMany('react:' . $uid, 600, 3600)) {
                return self::failure('Çok sık tepki veriyorsun. Biraz sonra dene.', 'rate_limited', 429);
            }
        }

        return [
            'ok' => true,
            'payload' => $payload,
            'user' => $user,
            'body' => null,
        ];
    }

    protected static function isProtectedMutation()
    {
        $method = strtoupper((string) Request::method());
        if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return false;
        }
        $path = '/' . ltrim((string) Request::path(), '/');
        $open = [
            '/api/v1/auth/login',
            '/api/v1/auth/signup',
            '/api/v1/auth/logout',
            '/api/v1/auth/verify',
            '/api/v1/auth/resend',
            '/api/v1/auth/forgot',
            '/api/v1/auth/reset',
        ];
        foreach ($open as $prefix) {
            if ($path === $prefix || strpos($path, $prefix . '/') === 0) {
                return false;
            }
        }
        return true;
    }

    public static function blacklist(array $payload)
    {
        $ttl = max(1, (int) $payload['exp'] - time());
        Cache::put('neobaraka_jwt_blacklist_' . $payload['jti'], true, $ttl);
    }

    public static function optionalUserId()
    {
        try {
            $token = self::extractBearerToken();
            if (!$token) {
                return null;
            }
            $payload = self::decode($token);
            if (!$payload) {
                return null;
            }
            $id = (int) $payload['sub'];
            return $id > 0 ? $id : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function extractBearerToken()
    {
        $header = (string) Request::header('Authorization', '');
        if ($header === '') {
            $header = (string) Request::server('HTTP_AUTHORIZATION', '');
        }
        if ($header === '') {
            $header = (string) Request::server('REDIRECT_HTTP_AUTHORIZATION', '');
        }
        if ($header === '' && function_exists('getallheaders')) {
            $headers = getallheaders();
            if (is_array($headers)) {
                if (isset($headers['Authorization'])) {
                    $header = (string) $headers['Authorization'];
                } elseif (isset($headers['authorization'])) {
                    $header = (string) $headers['authorization'];
                }
            }
        }
        if (!preg_match('/^Bearer\s+(.+)$/i', $header, $matches)) {
            return null;
        }

        return trim($matches[1]);
    }

    protected static function decode($token)
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;
        $signed = $headerEncoded . '.' . $payloadEncoded;
        $expected = self::base64UrlEncode(hash_hmac('sha256', $signed, self::signingKey(), true));
        if (!hash_equals($expected, $signatureEncoded)) {
            return null;
        }

        $payload = json_decode(self::base64UrlDecode($payloadEncoded), true);
        if (!is_array($payload) || empty($payload['sub']) || empty($payload['exp']) || empty($payload['jti'])) {
            return null;
        }

        if ((int) $payload['exp'] < time()) {
            return null;
        }

        if (Cache::get('neobaraka_jwt_blacklist_' . $payload['jti'])) {
            return null;
        }

        return $payload;
    }

    protected static function signingKey()
    {
        $key = (string) Config::get('app.key');
        if (strpos($key, 'base64:') === 0) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded !== false) {
                return $decoded;
            }
        }

        return $key;
    }

    protected static function base64UrlEncode($value)
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    protected static function base64UrlDecode($value)
    {
        $pad = strlen($value) % 4;
        if ($pad > 0) {
            $value .= str_repeat('=', 4 - $pad);
        }

        return base64_decode(strtr($value, '-_', '+/'));
    }

    protected static function failure($message, $code, $status = 401)
    {
        return [
            'ok' => false,
            'status' => (int) $status,
            'payload' => null,
            'user' => null,
            'body' => ['error' => $message, 'code' => $code],
        ];
    }
}
