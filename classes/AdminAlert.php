<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\Cache;
use Livstag\Neobaraka\Models\Entry;
use Livstag\Neobaraka\Models\User;

/**
 * Mail site administrators about signup, activation, and first entry.
 */
class AdminAlert
{
    public static function notify($kind, User $actor, $extra = [])
    {
        try {
            $admins = User::where('role', 'admin')
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();
            if ($admins->isEmpty()) {
                return;
            }

            $stats = self::stats();
            $labels = [
                'signup'      => 'yeni hesap acildi',
                'activate'    => 'hesap aktive edildi',
                'first_entry' => 'ilk entry girildi',
            ];
            $event = isset($labels[$kind]) ? $labels[$kind] : (string) $kind;
            $subjects = [
                'signup'      => 'neobaraka — yeni kayit',
                'activate'    => 'neobaraka — aktivasyon',
                'first_entry' => 'neobaraka — ilk entry',
            ];
            $subject = isset($subjects[$kind]) ? $subjects[$kind] : 'neobaraka — haber';

            $payload = [
                'event'    => $event,
                'kind'     => $kind,
                'username' => $actor->username,
                'email'    => $actor->email,
                'userId'   => (int) $actor->id,
                'members'  => $stats['members'],
                'entries'  => $stats['entries'],
                'url'      => AppMail::introUrl(),
                'title'    => isset($extra['title']) ? (string) $extra['title'] : '',
                'entryId'  => isset($extra['entryId']) ? (int) $extra['entryId'] : 0,
            ];

            foreach ($admins as $admin) {
                AppMail::sendAdminAlert($admin, $subject, $payload);
            }
        } catch (\Throwable $e) {
            \Log::warning('neobaraka admin alert: ' . $e->getMessage());
        }
    }

    public static function stats()
    {
        $members = (int) User::whereNotNull('email_verified_at')->count();
        $entries = (int) Entry::count();

        // Cache refresh is best-effort; mail must not depend on it.
        try {
            Cache::forget('nb:stats:members');
            Cache::forget('nb:stats:entries');
            Cache::put('nb:stats:members', $members, 5);
            Cache::put('nb:stats:entries', $entries, 5);
        } catch (\Throwable $e) {
            \Log::warning('neobaraka admin alert cache: ' . $e->getMessage());
        }

        return ['members' => $members, 'entries' => $entries];
    }
}
