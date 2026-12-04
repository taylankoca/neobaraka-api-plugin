<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\DB;

/**
 * Kullanıcının sitede yaptığı işlerin kısa kaydı.
 * Şifre, mesaj ve entry metni yazılmaz.
 */
class ActivityLog
{
    public static function note($userId, $summary, $collapse = false)
    {
        try {
            $userId = (int) $userId;
            $summary = self::clip($summary, 240);
            if ($userId < 1 || $summary === '') {
                return;
            }

            if ($collapse) {
                $last = DB::table('livstag_neobaraka_activity_logs')
                    ->where('user_id', $userId)
                    ->orderByDesc('id')
                    ->first();
                if ($last && (string) $last->summary === $summary) {
                    $then = strtotime((string) $last->created_at);
                    if ($then && (time() - $then) < 120) {
                        return;
                    }
                }
            }

            DB::table('livstag_neobaraka_activity_logs')->insert([
                'user_id'    => $userId,
                'summary'    => $summary,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            \Log::warning('neobaraka activity log: ' . $e->getMessage());
        }
    }

    public static function forUser($userId, $limit = 200)
    {
        $userId = (int) $userId;
        if ($userId < 1) {
            return [];
        }

        return DB::table('livstag_neobaraka_activity_logs')
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->limit((int) $limit)
            ->get()
            ->all();
    }

    public static function clip($value, $max = 80)
    {
        $value = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $value)));
        $max = (int) $max;
        if ($max < 1) {
            return '';
        }
        if (mb_strlen($value, 'UTF-8') <= $max) {
            return $value;
        }
        return rtrim(mb_substr($value, 0, $max, 'UTF-8')) . '…';
    }
}
