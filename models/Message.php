<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * İki kullanıcı arasındaki özel mesaj.
 */
class Message extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'livstag_neobaraka_messages';

    protected $fillable = ['sender_id', 'receiver_id', 'content', 'is_read'];

    protected $casts = ['is_read' => 'boolean'];

    public $rules = [
        'sender_id'   => 'required|integer|exists:livstag_neobaraka_users,id',
        'receiver_id' => 'required|integer|exists:livstag_neobaraka_users,id|different:sender_id',
        'content'     => 'required|min:1|max:5000',
    ];

    public $belongsTo = [
        'sender'   => [User::class, 'key' => 'sender_id'],
        'receiver' => [User::class, 'key' => 'receiver_id'],
    ];

    public function getContentExcerptAttribute()
    {
        return mb_substr((string) $this->content, 0, 60) . (mb_strlen((string) $this->content) > 60 ? '…' : '');
    }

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
