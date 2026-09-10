<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;

class RateLimit
{
    public static function clientIp()
    {
        $cf = trim((string) Request::header('CF-Connecting-IP', ''));
        if ($cf !== '' && filter_var($cf, FILTER_VALIDATE_IP)) {
            return $cf;
        }
        $xff = trim((string) Request::header('X-Forwarded-For', ''));
        if ($xff !== '') {
            $first = trim(explode(',', $xff)[0]);
            if (filter_var($first, FILTER_VALIDATE_IP)) {
                return $first;
            }
        }
        return (string) Request::ip();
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
