<?php namespace Livstag\Neobaraka;

use Backend;
use System\Classes\PluginBase;

/**
 * NeoBaraka plugin - ODTÜ topluluğu sözlük platformu için backend
 * paneli ve REST API çekirdeği.
 *
 * Bu plugin RainLab Builder konvansiyonlarına uygun şekilde:
 *  - Backend permission'ları (livstag.neobaraka.*) kayıt ettirir
 *  - Sol menüde "NeoBaraka" başlığı ve alt menüleri açar
 *  - Yazar / başlık / entry / oy / favori / mesaj / bildirim / takip
 *    kayıtlarını yöneten 8 backend controller sağlar
 *  - tr ve en için lang dosyaları içerir
 *  - Tema katmanı (`neobaraka-api-theme`) ile JWT tabanlı API'yı paylaşır
 */
class Plugin extends PluginBase
{
    /**
     * pluginDetails - eklenti meta bilgileri
     */
    public function pluginDetails()
    {
        return [
            'name'        => 'livstag.neobaraka::lang.plugin.name',
            'description' => 'livstag.neobaraka::lang.plugin.description',
            'author'      => 'Livstag',
            'icon'        => 'icon-book',
            'homepage'    => 'https://neobaraka.com',
        ];
    }

    /**
     * register - servis sağlayıcısının çağrıldığı an.
     */
    public function register()
    {
    }

    /**
     * boot - tüm plugin'ler yüklendikten sonra çalışır.
     */
    public function boot()
    {
    }

    /**
     * registerPermissions - bu plugin için arka uç izinlerini bildirir.
     * İzinler dot-notation ile (livstag.neobaraka.*) tanımlıdır ve
     * navigation menüsünde her bir alt menünün görünürlüğünü kontrol eder.
     */
    public function registerPermissions()
    {
        return [
            'livstag.neobaraka.access_settings' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_settings',
            ],
            'livstag.neobaraka.access_users' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_users',
            ],
            'livstag.neobaraka.access_titles' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_titles',
            ],
            'livstag.neobaraka.access_entries' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_entries',
            ],
            'livstag.neobaraka.moderate_entries' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.moderate_entries',
            ],
            'livstag.neobaraka.access_votes' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_votes',
            ],
            'livstag.neobaraka.access_favorites' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_favorites',
            ],
            'livstag.neobaraka.access_messages' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_messages',
            ],
            'livstag.neobaraka.access_notifications' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_notifications',
            ],
            'livstag.neobaraka.access_followers' => [
                'tab'   => 'livstag.neobaraka::lang.permissions.tab',
                'label' => 'livstag.neobaraka::lang.permissions.access_followers',
            ],
        ];
    }

    /**
     * registerNavigation - sol kenar çubuğundaki "NeoBaraka" menüsünü
     * ve tüm alt menüleri kayıt eder. Her alt menü, ilgili izin
     * koduyla korunur.
     */
    public function registerNavigation()
    {
        return [
            'neobaraka' => [
                'label'       => 'livstag.neobaraka::lang.navigation.main',
                'url'         => Backend::url('livstag/neobaraka/titles'),
                'icon'        => 'icon-book',
                'permissions' => ['livstag.neobaraka.*'],
                'order'       => 500,

                'sideMenu' => [
                    'titles' => [
                        'label'       => 'livstag.neobaraka::lang.navigation.titles',
                        'icon'        => 'icon-tags',
                        'url'         => Backend::url('livstag/neobaraka/titles'),
                        'permissions' => ['livstag.neobaraka.access_titles'],
                    ],
                    'entries' => [
                        'label'       => 'livstag.neobaraka::lang.navigation.entries',
                        'icon'        => 'icon-pencil',
                        'url'         => Backend::url('livstag/neobaraka/entries'),
                        'permissions' => ['livstag.neobaraka.access_entries'],
                    ],
                    'entryvotes' => [
                        'label'       => 'livstag.neobaraka::lang.navigation.entryvotes',
                        'icon'        => 'icon-thumbs-up',
                        'url'         => Backend::url('livstag/neobaraka/entryvotes'),
                        'permissions' => ['livstag.neobaraka.access_votes'],
                    ],
                    'favorites' => [
                        'label'       => 'livstag.neobaraka::lang.navigation.favorites',
                        'icon'        => 'icon-star',
                        'url'         => Backend::url('livstag/neobaraka/favorites'),
                        'permissions' => ['livstag.neobaraka.access_favorites'],
                    ],
                    'users' => [
                        'label'       => 'livstag.neobaraka::lang.navigation.users',
                        'icon'        => 'icon-users',
                        'url'         => Backend::url('livstag/neobaraka/users'),
                        'permissions' => ['livstag.neobaraka.access_users'],
                    ],
                    'followers' => [
                        'label'       => 'livstag.neobaraka::lang.navigation.followers',
                        'icon'        => 'icon-user-plus',
                        'url'         => Backend::url('livstag/neobaraka/followers'),
                        'permissions' => ['livstag.neobaraka.access_followers'],
                    ],
                    'messages' => [
                        'label'       => 'livstag.neobaraka::lang.navigation.messages',
                        'icon'        => 'icon-envelope',
                        'url'         => Backend::url('livstag/neobaraka/messages'),
                        'permissions' => ['livstag.neobaraka.access_messages'],
                    ],
                    'notifications' => [
                        'label'       => 'livstag.neobaraka::lang.navigation.notifications',
                        'icon'        => 'icon-bell',
                        'url'         => Backend::url('livstag/neobaraka/notifications'),
                        'permissions' => ['livstag.neobaraka.access_notifications'],
                    ],
                ],
            ],
        ];
    }
}
