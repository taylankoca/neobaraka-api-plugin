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
    public $table = 'livstag_neobaraka_notifications';

    protected $fillable = ['user_id', 'actor_id', 'type', 'reference_id', 'content', 'is_read'];

    public $timestamps = false;

    protected $casts = ['is_read' => 'boolean'];

    public $belongsTo = [
        'user'  => [User::class, 'key' => 'user_id'],
        'actor' => [User::class, 'key' => 'actor_id'],
    ];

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
