<?php namespace Livstag\Neobaraka\Classes;

use Livstag\Neobaraka\Models\Notification;
use Livstag\Neobaraka\Models\User;

/**
 * Quiet email nudge for unread in-app notices.
 * Waits 3 hours, one mail per batch, never says "bildirim".
 */
class NotifReminder
{
    const DELAY_SECONDS = 3 * 3600;
    const MAX_PER_RUN = 20;

    public static function sendDue()
    {
        $cutoff = gmdate('Y-m-d H:i:s', time() - self::DELAY_SECONDS);

        $userIds = Notification::where('is_read', 0)
            ->whereNull('reminded_at')
            ->where('created_at', '<=', $cutoff)
            ->distinct()
            ->orderBy('user_id')
            ->limit(self::MAX_PER_RUN)
            ->pluck('user_id');

        if (!$userIds || count($userIds) === 0) {
            return ['sent' => 0, 'failed' => 0];
        }

        $sent = 0;
        $failed = 0;

        foreach ($userIds as $uid) {
            $uid = (int) $uid;
            $user = User::find($uid);
            if (!$user || !$user->hasVerifiedEmail() || trim((string) $user->email) === '') {
                self::markBatch($uid);
                continue;
            }

            try {
                AppMail::sendNudge($user);
                self::markBatch($uid);
                $sent++;
                ActivityLog::note($uid, 'okunmamis bildirim hatirlatma maili gitti', true);
            } catch (\Throwable $e) {
                $failed++;
            }
        }

        return ['sent' => $sent, 'failed' => $failed];
    }

    protected static function markBatch($userId)
    {
        Notification::where('user_id', (int) $userId)
            ->where('is_read', 0)
            ->whereNull('reminded_at')
            ->update(['reminded_at' => gmdate('Y-m-d H:i:s')]);
    }
}
