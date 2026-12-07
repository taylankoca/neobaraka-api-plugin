<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Models\User;

/**
 * Model
 */
class Message extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    protected $casts = ['is_read' => 'boolean'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_neobaraka_messages';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Model relationships
     */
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
            'parentId' => $this->parent_id ? (int) $this->parent_id : null,
        ];
    }
}
