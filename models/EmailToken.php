<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Models\User;

class EmailToken extends Model
{
    public $timestamps = false;
    public $table = 'livstag_neobaraka_email_tokens';

    public $belongsTo = [
        'user' => [User::class, 'key' => 'user_id'],
    ];

    public static function issue(User $user, $type, $hours = 24)
    {
        static::where('user_id', (int) $user->id)->where('type', $type)->delete();
        $raw = bin2hex(random_bytes(32));
        $row = new static();
        $row->user_id = (int) $user->id;
        $row->type = $type;
        $row->token_hash = hash('sha256', $raw);
        $row->expires_at = date('Y-m-d H:i:s', time() + ((int) $hours * 3600));
        $row->created_at = date('Y-m-d H:i:s');
        $row->save();
        return $raw;
    }

    public static function consume($raw, $type)
    {
        $raw = trim((string) $raw);
        if ($raw === '' || strlen($raw) < 16) {
            return null;
        }
        $row = static::where('token_hash', hash('sha256', $raw))
            ->where('type', $type)
            ->first();
        if (!$row) {
            return null;
        }
        if (strtotime((string) $row->expires_at) < time()) {
            $row->delete();
            return null;
        }
        $user = User::find((int) $row->user_id);
        $row->delete();
        return $user ?: null;
    }
}
