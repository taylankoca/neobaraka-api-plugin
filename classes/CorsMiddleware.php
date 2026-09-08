<?php namespace Livstag\Neobaraka\Classes;

use Closure;

/**
 * Tarayıcıdan gelen preflight (OPTIONS) ve normal API yanıtlarına CORS ekler.
 */
class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        $headers = [
            'Access-Control-Allow-Origin'      => '*',
            'Access-Control-Allow-Methods'     => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
            'Access-Control-Allow-Headers'     => 'Authorization, Content-Type, Accept',
            'Access-Control-Max-Age'           => '86400',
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
}
