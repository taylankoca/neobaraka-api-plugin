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
