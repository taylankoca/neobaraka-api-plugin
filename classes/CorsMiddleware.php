<?php namespace Livstag\Neobaraka\Classes;

use Closure;
use Illuminate\Support\Facades\Config;

/**
 * Tarayıcıdan gelen preflight (OPTIONS) ve normal API yanıtlarına CORS ekler.
 */
class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        $origin = $this->allowOrigin($request);
        $headers = [
            'Access-Control-Allow-Origin'      => $origin,
            'Access-Control-Allow-Methods'     => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
            'Access-Control-Allow-Headers'     => 'Authorization, Content-Type, Accept',
            'Access-Control-Max-Age'           => '86400',
            'Vary'                             => 'Origin',
            'X-Content-Type-Options'           => 'nosniff',
            'X-Frame-Options'                  => 'DENY',
            'Referrer-Policy'                  => 'strict-origin-when-cross-origin',
        ];

        if (strtoupper($request->getMethod()) === 'OPTIONS') {
            return response('', 204, $headers);
        }

        $path = (string) $request->getPathInfo();
        if (strpos($path, '/api/') === 0) {
            $ip = RateLimit::actorIp();
            $retry = RateLimit::banRemaining($ip);
            if ($retry > 0 || RateLimit::tooMany('ip:' . $ip, 180, 60)) {
                if ($retry <= 0) {
                    RateLimit::strike($ip);
                    $retry = RateLimit::retryAfter('ip:' . $ip, 60);
                }
                $headers['Retry-After'] = (string) $retry;
                return response()->json(
                    ['error' => 'Çok fazla istek. Biraz bekle.', 'code' => 'rate_limited', 'retryAfter' => $retry],
                    429,
                    $headers
                );
            }
        }

        $response = $next($request);
        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }

        return $response;
    }

    protected function allowOrigin($request)
    {
        $allowed = [
            'https://neobaraka.com',
            'https://www.neobaraka.com',
        ];
        if (Config::get('app.debug')) {
            $allowed[] = 'http://localhost:3000';
            $allowed[] = 'http://127.0.0.1:3000';
        }
        $origin = trim((string) $request->headers->get('Origin', ''));
        if ($origin !== '' && in_array($origin, $allowed, true)) {
            return $origin;
        }
        return 'https://neobaraka.com';
    }
}
