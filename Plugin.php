<?php namespace Livstag\Neobaraka;

use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function boot()
    {
        $kernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
        $kernel->pushMiddleware(\Livstag\Neobaraka\Classes\CorsMiddleware::class);
        $kernel->pushMiddleware(\Livstag\Neobaraka\Classes\TrafficMiddleware::class);
    }

    public function registerComponents()
    {
    }

    public function registerSettings()
    {
    }

    public function registerMailTemplates()
    {
        return [
            'livstag.neobaraka::mail.verify' => 'Kayıt e-posta doğrulama',
            'livstag.neobaraka::mail.reset'  => 'Şifre sıfırlama',
        ];
    }
}
