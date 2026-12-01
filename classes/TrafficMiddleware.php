<?php namespace Livstag\Neobaraka\Classes;

use Closure;

/**
 * API isteklerinin trafik kaydını, yanıt döndükten sonra yazar.
 */
class TrafficMiddleware
{
    public function handle($request, Closure $next)
    {
        $request->attributes->set('nb_traffic_started', time());
        return $next($request);
    }

    public function terminate($request, $response)
    {
        $path = (string) $request->getPathInfo();
        if (strpos($path, '/api/') !== 0) {
            return;
        }
        if (strpos($path, '/api/v1/internal/traffic') === 0) {
            return;
        }
        if (strtoupper((string) $request->getMethod()) === 'OPTIONS') {
            return;
        }

        $started = (int) $request->attributes->get('nb_traffic_started', time());
        TrafficLog::fromHttp($request, $response, $started);
    }
}
