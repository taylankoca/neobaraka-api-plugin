<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * 5651 md. 5/3 trafik kaydı. Bir yıldan eski satırlar silinir.
 * İstek gövdesi, sorgu dizisi ve parola yazılmaz.
 */
class TrafficLog
{
    public static function record(array $fields)
    {
        try {
            self::purgeIfDue();

            $sourceIp = self::ip($fields['source_ip'] ?? '');
            if ($sourceIp === '') {
                return;
            }

            $started = self::stamp($fields['started_at'] ?? null);
            $finished = self::stamp($fields['finished_at'] ?? null) ?: $started;
            $row = [
                'started_at'  => $started,
                'finished_at' => $finished,
                'source_ip'   => $sourceIp,
                'source_port' => self::port($fields['source_port'] ?? null),
                'dest_ip'     => self::ip($fields['dest_ip'] ?? '') ?: null,
                'dest_port'   => self::port($fields['dest_port'] ?? null),
                'method'      => substr(strtoupper(preg_replace('/[^A-Z]/i', '', (string) ($fields['method'] ?? 'GET'))), 0, 8) ?: 'GET',
                'path'        => self::path($fields['path'] ?? '/'),
                'service'     => substr(preg_replace('/[^a-z0-9_-]/i', '', (string) ($fields['service'] ?? 'api')), 0, 16) ?: 'api',
                'status_code' => self::status($fields['status_code'] ?? null),
                'bytes_in'    => self::bytes($fields['bytes_in'] ?? null),
                'bytes_out'   => self::bytes($fields['bytes_out'] ?? null),
                'user_id'     => self::userId($fields['user_id'] ?? null),
            ];
            $row['row_hash'] = hash('sha256', implode('|', [
                $row['started_at'],
                $row['finished_at'],
                $row['source_ip'],
                (string) $row['source_port'],
                (string) $row['dest_ip'],
                (string) $row['dest_port'],
                $row['method'],
                $row['path'],
                $row['service'],
                (string) $row['status_code'],
                (string) $row['bytes_in'],
                (string) $row['bytes_out'],
                (string) $row['user_id'],
            ]));

            DB::table('livstag_neobaraka_traffic_logs')->insert($row);
        } catch (\Throwable $e) {
            \Log::warning('neobaraka traffic log: ' . $e->getMessage());
        }
    }

    public static function fromHttp($request, $response, $startedAt)
    {
        $address = RateLimit::clientAddress();
        $bytesOut = null;
        if (is_object($response) && method_exists($response, 'headers')) {
            $bytesOut = $response->headers->get('Content-Length');
        }

        self::record([
            'started_at'  => date('Y-m-d H:i:s', (int) $startedAt),
            'finished_at' => date('Y-m-d H:i:s'),
            'source_ip'   => $address['ip'],
            'source_port' => $address['port'],
            'dest_ip'     => $address['dest_ip'],
            'dest_port'   => $address['dest_port'],
            'method'      => $request->getMethod(),
            'path'        => $request->getPathInfo(),
            'service'     => 'api',
            'status_code' => is_object($response) && method_exists($response, 'getStatusCode') ? $response->getStatusCode() : null,
            'bytes_in'    => $request->headers->get('Content-Length'),
            'bytes_out'   => $bytesOut,
            'user_id'     => JwtAuth::optionalUserId(),
        ]);
    }

    public static function purgeIfDue()
    {
        if (!Cache::add('nb_traffic_purge', 1, 86400)) {
            return;
        }

        $cutoff = date('Y-m-d H:i:s', strtotime('-1 year'));
        do {
            $deleted = DB::table('livstag_neobaraka_traffic_logs')
                ->where('started_at', '<', $cutoff)
                ->limit(2000)
                ->delete();
        } while ($deleted === 2000);
    }

    protected static function stamp($value)
    {
        if ($value === null || $value === '') {
            return date('Y-m-d H:i:s');
        }
        if (is_numeric($value)) {
            return date('Y-m-d H:i:s', (int) $value);
        }
        $ts = strtotime((string) $value);
        if ($ts === false) {
            return date('Y-m-d H:i:s');
        }
        return date('Y-m-d H:i:s', $ts);
    }

    protected static function ip($value)
    {
        $value = trim((string) $value);
        if ($value !== '' && filter_var($value, FILTER_VALIDATE_IP)) {
            return $value;
        }
        return '';
    }

    protected static function port($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        $port = (int) $value;
        if ($port < 1 || $port > 65535) {
            return null;
        }
        return $port;
    }

    protected static function status($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        $status = (int) $value;
        if ($status < 100 || $status > 599) {
            return null;
        }
        return $status;
    }

    protected static function bytes($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        $n = (int) $value;
        if ($n < 0) {
            return null;
        }
        return $n;
    }

    protected static function userId($value)
    {
        $id = (int) $value;
        return $id > 0 ? $id : null;
    }

    protected static function path($value)
    {
        $path = explode('?', (string) $value, 2)[0];
        $path = '/' . ltrim($path, '/');
        if (strlen($path) > 512) {
            $path = substr($path, 0, 512);
        }
        return $path;
    }
}
