<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Bildirim kuyruğu.
 *
 * type alanı: 'vote', 'fav', 'mention', 'message', 'follow'.
 * reference_id ilgili entry / mesaj / user id'sini gösterebilir.
 */
class Notification extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'livstag_neobaraka_notifications';

    protected $fillable = ['user_id', 'actor_id', 'type', 'reference_id', 'content', 'is_read'];

    protected $casts = ['is_read' => 'boolean'];

    public $rules = [
        'user_id' => 'required|integer|exists:livstag_neobaraka_users,id',
        'type'    => 'required|in:vote,fav,mention,message,follow',
    ];

    public $belongsTo = [
        'user'  => [User::class, 'key' => 'user_id'],
        'actor' => [User::class, 'key' => 'actor_id'],
    ];

    public static function getTypeOptions()
    {
        return [
            'vote'    => 'livstag.neobaraka::lang.notifications.type_vote',
            'fav'     => 'livstag.neobaraka::lang.notifications.type_fav',
            'mention' => 'livstag.neobaraka::lang.notifications.type_mention',
            'message' => 'livstag.neobaraka::lang.notifications.type_message',
            'follow'  => 'livstag.neobaraka::lang.notifications.type_follow',
        ];
    }

    public function toPublicArray()
    {
        return [
            'id'      => (int) $this->id,
            'type'    => $this->type,
            'user'    => $this->actor ? $this->actor->username : null,
            'content' => $this->content,
            'date'    => $this->created_at,
            'isRead'  => (bool) $this->is_read,
        ];
    }
}
