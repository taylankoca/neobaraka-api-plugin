<?php namespace Livstag\Neobaraka;

use System\Classes\PluginBase;

/**
 * NeoBaraka plugin - ODTÜ topluluğu dijital hafıza & sözlük platformu.
 *
 * Sağladığı özellikler:
 *  - Kullanıcı kaydı / JWT tabanlı kimlik doğrulama
 *  - Başlık (title) ve entry yönetimi
 *  - Upvote / downvote oylama
 *  - Favoriler
 *  - Takip sistemi
 *  - Özel mesajlaşma
 *  - Bildirim kuyruğu
 */
class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name'        => 'NeoBaraka API',
            'description' => 'NeoBaraka sözlük platformu için REST API çekirdeği.',
            'author'      => 'Livstag',
            'icon'        => 'icon-book',
            'homepage'    => 'https://neobaraka.com',
        ];
    }

    public function register()
    {
    }

    public function boot()
    {
    }
}
