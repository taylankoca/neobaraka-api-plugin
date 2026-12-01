<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;

class RateLimit
{
    public static function clientIp()
    {
        return self::clientAddress()['ip'];
    }

    /**
     * Hız sınırı ve yasak için kimlik. Uç sırrı yoksa istemcinin yazdığı
     * yönlendirme başlığına güvenilmez; TCP adresi kullanılır.
     * Bilinen site çıkışındaysa Cloudflare başlığındaki ziyaretçi alınır.
     */
    public static function actorIp()
    {
        $trusted = self::trustedClientIp();
        if ($trusted !== '') {
            return $trusted;
        }

        $remote = trim((string) Request::server('REMOTE_ADDR', ''));
        if ($remote !== '' && self::isEdgePeer($remote)) {
            $cf = trim((string) Request::header('CF-Connecting-IP', ''));
            if ($cf !== '' && filter_var($cf, FILTER_VALIDATE_IP)) {
                return $cf;
            }
        }

        if ($remote !== '' && filter_var($remote, FILTER_VALIDATE_IP)) {
            return $remote;
        }

        return '0.0.0.0';
    }

    public static function banned($ip)
    {
        return self::banRemaining($ip) > 0;
    }

    public static function banRemaining($ip)
    {
        $until = (int) Cache::get('nb_ban_' . md5((string) $ip));
        $left = $until - time();
        return $left > 0 ? $left : 0;
    }

    public static function ban($ip, $seconds)
    {
        $seconds = max(60, (int) $seconds);
        Cache::put('nb_ban_' . md5((string) $ip), time() + $seconds, $seconds);
    }

    /**
     * On dakikada üç kez sınıra çarpınca otuz dakika kapatır.
     */
    public static function strike($ip)
    {
        $key = 'nb_strike_' . md5((string) $ip);
        $now = time();
        $row = Cache::get($key);
        if (!is_array($row) || ($now - (int) $row['start']) >= 600) {
            Cache::put($key, ['start' => $now, 'n' => 1], 600);
            return;
        }
        $n = (int) $row['n'] + 1;
        $ttl = max(1, 600 - ($now - (int) $row['start']));
        Cache::put($key, ['start' => $row['start'], 'n' => $n], $ttl);
        if ($n >= 3) {
            self::ban($ip, 1800);
        }
    }

    protected static function isEdgePeer($ip)
    {
        $list = (string) env('NEOBARAKA_EDGE_IPS', '');
        foreach (preg_split('/[\s,]+/', $list, -1, PREG_SPLIT_NO_EMPTY) as $item) {
            if (hash_equals($item, $ip)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Kaynak adres. Uç sunucu sırrı doğrulanırsa ziyaretçinin adresi alınır;
     * o zaman TCP portu bize ulaşmadığı için port boş kalır.
     */
    public static function clientAddress()
    {
        $claimed = self::trustedClientIp();
        if ($claimed !== '') {
            return [
                'ip' => $claimed,
                'port' => null,
                'dest_ip' => self::destIp(),
                'dest_port' => 443,
            ];
        }

        $cf = trim((string) Request::header('CF-Connecting-IP', ''));
        if ($cf !== '' && filter_var($cf, FILTER_VALIDATE_IP)) {
            return [
                'ip' => $cf,
                'port' => null,
                'dest_ip' => self::destIp(),
                'dest_port' => 443,
            ];
        }

        $xff = trim((string) Request::header('X-Forwarded-For', ''));
        if ($xff !== '') {
            $first = trim(explode(',', $xff)[0]);
            if (filter_var($first, FILTER_VALIDATE_IP)) {
                return [
                    'ip' => $first,
                    'port' => null,
                    'dest_ip' => self::destIp(),
                    'dest_port' => 443,
                ];
            }
        }

        $port = (int) Request::server('REMOTE_PORT');
        $destPort = (int) Request::server('SERVER_PORT');

        return [
            'ip' => (string) Request::ip(),
            'port' => ($port >= 1 && $port <= 65535) ? $port : null,
            'dest_ip' => self::destIp(),
            'dest_port' => ($destPort >= 1 && $destPort <= 65535) ? $destPort : null,
        ];
    }

    protected static function trustedClientIp()
    {
        $secret = (string) env('NEOBARAKA_EDGE_SECRET', '');
        $given = (string) Request::header('X-Neobaraka-Edge-Secret', '');
        if ($secret === '' || $given === '' || !hash_equals($secret, $given)) {
            return '';
        }
        $ip = trim((string) Request::header('X-Neobaraka-Client-Ip', ''));
        if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
        return '';
    }

    protected static function destIp()
    {
        $addr = trim((string) Request::server('SERVER_ADDR', ''));
        if ($addr !== '' && filter_var($addr, FILTER_VALIDATE_IP)) {
            return $addr;
        }
        return null;
    }

    /**
     * Sabit pencerede sayaç. Aşılırsa true.
     */
    public static function tooMany($key, $max, $windowSec)
    {
        $cacheKey = 'nb_rl_' . md5((string) $key);
        $now = time();
        $row = Cache::get($cacheKey);
        if (!is_array($row) || ($now - (int) $row['start']) >= $windowSec) {
            Cache::put($cacheKey, ['start' => $now, 'n' => 1], $windowSec);
            return false;
        }
        $n = (int) $row['n'] + 1;
        $ttl = max(1, $windowSec - ($now - (int) $row['start']));
        Cache::put($cacheKey, ['start' => $row['start'], 'n' => $n], $ttl);
        return $n > (int) $max;
    }

    public static function retryAfter($key, $windowSec)
    {
        $cacheKey = 'nb_rl_' . md5((string) $key);
        $row = Cache::get($cacheKey);
        if (!is_array($row)) {
            return $windowSec;
        }
        return max(1, $windowSec - (time() - (int) $row['start']));
    }
}
