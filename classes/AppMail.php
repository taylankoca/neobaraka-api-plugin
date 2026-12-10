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

    public static function introUrl()
    {
        $url = self::frontendUrl();
        return preg_replace('#^(https?://)(?!www\.)#', '$1www.', $url, 1);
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

    public static function sendVerifyRemind(User $user, $rawToken)
    {
        $url = self::frontendUrl() . '/dogrula/' . rawurlencode($rawToken);
        Mail::send('livstag.neobaraka::mail.verify-remind', [
            'username' => $user->username,
            'url'      => $url,
        ], function ($message) use ($user) {
            $message->to($user->email, $user->username);
            $message->subject('neobaraka — kayıt yarım kaldı');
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

    public static function makePassword($length = 10)
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $max = strlen($alphabet) - 1;
        $out = '';
        for ($i = 0; $i < $length; $i++) {
            $out .= $alphabet[random_int(0, $max)];
        }
        return $out;
    }

    public static function sendIntro($email)
    {
        $url = self::introUrl();
        Mail::send('livstag.neobaraka::mail.intro', [
            'url' => $url,
        ], function ($message) use ($email) {
            $message->to($email);
        });
    }

    public static function sendIssuedPassword(User $user, $password)
    {
        Mail::send('livstag.neobaraka::mail.password', [
            'username' => $user->username,
            'password' => $password,
            'loginUrl' => self::frontendUrl() . '/giris',
        ], function ($message) use ($user) {
            $message->to($user->email, $user->username);
            $message->subject('neobaraka — giriş şifren');
        });
    }

    public static function sendNudge(User $user)
    {
        $url = self::introUrl();
        Mail::send('livstag.neobaraka::mail.nudge', [
            'username' => $user->username,
            'url'      => $url,
        ], function ($message) use ($user) {
            $message->to($user->email, $user->username);
            $message->subject('neobaraka');
        });
    }

    public static function sendAdminAlert(User $admin, $subject, array $payload)
    {
        $vars = array_merge($payload, [
            'adminName' => $admin->username,
            'subject'   => $subject,
        ]);
        Mail::send('livstag.neobaraka::mail.admin-alert', $vars, function ($message) use ($admin, $subject) {
            $message->to($admin->email, $admin->username);
            $message->subject($subject);
        });
    }
}
