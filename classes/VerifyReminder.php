<?php namespace Livstag\Neobaraka\Classes;

use Livstag\Neobaraka\Models\EmailToken;
use Livstag\Neobaraka\Models\User;

/**
 * Reminder for accounts that signed up but never verified email.
 * Natural wait: 24 hours after registration, once only.
 */
class VerifyReminder
{
    const DELAY_SECONDS = 24 * 3600;
    const MAX_PER_RUN = 20;

    public static function sendDue()
    {
        $cutoff = date('Y-m-d H:i:s', time() - self::DELAY_SECONDS);

        $users = User::whereNull('email_verified_at')
            ->whereNull('verify_reminded_at')
            ->where('created_at', '<=', $cutoff)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->orderBy('id')
            ->limit(self::MAX_PER_RUN)
            ->get();

        $sent = 0;
        $failed = 0;

        foreach ($users as $user) {
            $email = trim((string) $user->email);
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $user->verify_reminded_at = date('Y-m-d H:i:s');
                $user->save();
                continue;
            }

            try {
                $raw = EmailToken::issue($user, 'verify', 48);
                AppMail::sendVerifyRemind($user, $raw);
                $user->verify_reminded_at = date('Y-m-d H:i:s');
                $user->save();
                $sent++;
                ActivityLog::note((int) $user->id, 'aktivasyon hatirlatma maili gitti', true);
            } catch (\Throwable $e) {
                $failed++;
            }
        }

        return ['sent' => $sent, 'failed' => $failed];
    }
}
