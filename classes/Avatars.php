<?php namespace Livstag\Neobaraka\Classes;

use DB;

/**
 * Profile pictures: each user may pick one of their own album photos.
 */
class Avatars
{
    protected static $memo = [];

    public static function forget($userId)
    {
        unset(self::$memo[(int) $userId]);
    }

    public static function urlFor($userId)
    {
        $userId = (int) $userId;
        if (!array_key_exists($userId, self::$memo)) {
            self::load([$userId]);
        }
        return self::$memo[$userId];
    }

    /** Resolve several users with one query. */
    public static function load(array $userIds)
    {
        $ids = [];
        foreach ($userIds as $id) {
            $id = (int) $id;
            if ($id > 0 && !array_key_exists($id, self::$memo)) {
                $ids[$id] = $id;
            }
        }
        if (!$ids) {
            return;
        }
        foreach ($ids as $id) {
            self::$memo[$id] = null;
        }

        try {
            $rows = DB::table('livstag_neobaraka_users as u')
                ->join('livstag_neobaraka_photos as p', 'p.id', '=', 'u.avatar_photo_id')
                ->whereIn('u.id', array_values($ids))
                ->whereColumn('p.user_id', 'u.id')
                ->whereNull('p.deleted_at')
                ->select('u.id as uid', 'p.id as pid')
                ->get();
        } catch (\Exception $e) {
            return;
        }

        foreach ($rows as $row) {
            self::$memo[(int) $row->uid] = '/api/v1/photos/' . (int) $row->pid . '/file';
        }
    }
}
