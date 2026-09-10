<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\Mail;
use Livstag\Neobaraka\Models\User;

class AppMail
{
    public static function frontendUrl()
    {
        $url = getenv('FRONTEND_URL');
        if (!$url) {
            $url = 'https://neobaraka.com';
        }
        return rtrim((string) $url, '/');
    }

    public static function sendVerify(User $user, $rawToken)
    {
        $url = self::frontendUrl() . '/dogrula/' . rawurlencode($rawToken);
        Mail::send('livstag.neobaraka::mail.verify', [
            'username' => $user->username,
            'url'      => $url,
        ], function ($message) use ($user) {
            $message->to($user->email, $user->username);
            $message->subject('neobaraka — e-posta doğrulama');
        });
    }

    public static function sendReset(User $user, $rawToken)
    {
        $url = self::frontendUrl() . '/sifre/' . rawurlencode($rawToken);
        Mail::send('livstag.neobaraka::mail.reset', [
            'username' => $user->username,
            'url'      => $url,
        ], function ($message) use ($user) {
            $message->to($user->email, $user->username);
            $message->subject('neobaraka — şifre sıfırlama');
        });
    }
}
