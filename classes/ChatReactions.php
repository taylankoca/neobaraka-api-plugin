<?php namespace Livstag\Neobaraka\Classes;

use Illuminate\Support\Facades\DB;

class ChatReactions
{
    const TABLE = 'livstag_neobaraka_chat_reactions';

    public static function keys()
    {
        return ['like', 'dislike', 'love', 'haha', 'wow', 'sad', 'thanks', 'fire'];
    }

    public static function empty_state()
    {
        return ['counts' => new \stdClass(), 'users' => new \stdClass(), 'mine' => null];
    }

    public static function forRange($kind, $since, $userId)
    {
        $rows = self::query($kind)
            ->where('r.target_id', '>=', max(1, (int) $since))
            ->get();

        return self::fold($rows, $userId);
    }

    public static function forIds($kind, array $ids, $userId)
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }

        $rows = self::query($kind)
            ->whereIn('r.target_id', $ids)
            ->get();

        return self::fold($rows, $userId);
    }

    public static function one($kind, $id, $userId)
    {
        $map = self::forIds($kind, [(int) $id], $userId);
        return isset($map[(int) $id]) ? $map[(int) $id] : self::empty_state();
    }

    protected static function query($kind)
    {
        return DB::table(self::TABLE . ' as r')
            ->leftJoin('livstag_neobaraka_users as u', 'u.id', '=', 'r.user_id')
            ->select('r.target_id', 'r.reaction', 'r.user_id', 'u.username')
            ->where('r.kind', $kind)
            ->orderBy('r.id');
    }

    protected static function fold($rows, $userId)
    {
        $out = [];
        foreach ($rows as $row) {
            $id = (int) $row->target_id;
            if (!isset($out[$id])) {
                $out[$id] = ['counts' => [], 'users' => [], 'mine' => null];
            }
            $key = (string) $row->reaction;
            $out[$id]['counts'][$key] = (isset($out[$id]['counts'][$key]) ? $out[$id]['counts'][$key] : 0) + 1;
            if ($row->username !== null) {
                if (!isset($out[$id]['users'][$key])) {
                    $out[$id]['users'][$key] = [];
                }
                if (count($out[$id]['users'][$key]) < 40) {
                    $out[$id]['users'][$key][] = (string) $row->username;
                }
            }
            if ((int) $row->user_id === (int) $userId) {
                $out[$id]['mine'] = $key;
            }
        }

        return $out;
    }

    public static function set($kind, $id, $userId, $reaction)
    {
        $kind = (string) $kind;
        $id = (int) $id;
        $userId = (int) $userId;

        DB::table(self::TABLE)
            ->where('kind', $kind)
            ->where('target_id', $id)
            ->where('user_id', $userId)
            ->delete();

        if ($reaction === null || $reaction === '') {
            return;
        }

        DB::table(self::TABLE)->insert([
            'kind'       => $kind,
            'target_id'  => $id,
            'user_id'    => $userId,
            'reaction'   => (string) $reaction,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
