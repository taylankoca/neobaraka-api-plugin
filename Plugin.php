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

    public function registerSchedule($schedule)
    {
        $schedule->call(function () {
            \Livstag\Neobaraka\Models\IntroMail::sendDue();
        })->everyMinute();

        $schedule->call(function () {
            \Livstag\Neobaraka\Classes\NotifReminder::sendDue();
        })->everyFiveMinutes();

        $schedule->call(function () {
            \Livstag\Neobaraka\Classes\VerifyReminder::sendDue();
        })->everyFiveMinutes();
    }

    public function registerMailTemplates()
    {
        return [
            'livstag.neobaraka::mail.verify' => 'Kayıt e-posta doğrulama',
            'livstag.neobaraka::mail.verify-remind' => 'Aktivasyon hatırlatması',
            'livstag.neobaraka::mail.reset'  => 'Şifre sıfırlama',
            'livstag.neobaraka::mail.intro'  => 'Stand tanıtım mektubu',
            'livstag.neobaraka::mail.nudge'  => 'Sessiz hatırlatma',
            'livstag.neobaraka::mail.admin-alert' => 'Yönetici olay bildirimi',
        ];
    }
}
