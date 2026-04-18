<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * İki kullanıcı arasındaki özel mesaj.
 */
class Message extends Model
{
    public $table = 'livstag_neobaraka_messages';

    protected $fillable = ['sender_id', 'receiver_id', 'content', 'is_read'];

    public $timestamps = false;

    protected $casts = ['is_read' => 'boolean'];

    public $belongsTo = [
        'sender'   => [User::class, 'key' => 'sender_id'],
        'receiver' => [User::class, 'key' => 'receiver_id'],
    ];

    public function toPublicArray()
    {
        return [
            'id'      => (int) $this->id,
            'from'    => $this->sender ? $this->sender->username : null,
            'to'      => $this->receiver ? $this->receiver->username : null,
            'content' => $this->content,
            'date'    => $this->created_at,
            'isRead'  => (bool) $this->is_read,
        ];
    }
}
