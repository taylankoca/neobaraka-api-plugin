<?php namespace Livstag\Neobaraka;

use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function boot()
    {
        $this->app->make(\Illuminate\Contracts\Http\Kernel::class)
            ->pushMiddleware(\Livstag\Neobaraka\Classes\CorsMiddleware::class);
    }

    public function registerComponents()
    {
    }

    public function registerSettings()
    {
    }
}
