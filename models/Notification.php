<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Models\Title;
use Livstag\Neobaraka\Models\User;

/**
 * Model
 */
class Notification extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    protected $casts = ['is_read' => 'boolean'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_neobaraka_notifications';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Model relationships
     */
    public $belongsTo = [
        'user'  => [User::class, 'key' => 'user_id'],
        'actor' => [User::class, 'key' => 'actor_id'],
    ];

    public static function getTypeOptions()
    {
        return [
            'vote'    => 'livstag.neobaraka::lang.neobaraka.type_vote',
            'fav'     => 'livstag.neobaraka::lang.neobaraka.type_fav',
            'mention' => 'livstag.neobaraka::lang.neobaraka.type_mention',
            'message' => 'livstag.neobaraka::lang.neobaraka.type_message',
            'follow'        => 'livstag.neobaraka::lang.neobaraka.type_follow',
            'photo_comment' => 'livstag.neobaraka::lang.neobaraka.type_photo_comment',
            'photo_view'    => 'livstag.neobaraka::lang.neobaraka.type_photo_view',
            'attachment_comment' => 'livstag.neobaraka::lang.neobaraka.type_attachment_comment',
            'neobook' => 'livstag.neobaraka::lang.neobaraka.type_neobook',
            'entry_moved' => 'livstag.neobaraka::lang.neobaraka.type_entry_moved',
        ];
    }

    public function toPublicArray()
    {
        $data = [
            'id'      => (int) $this->id,
            'type'    => $this->type,
            'user'    => $this->actor ? $this->actor->username : null,
            'content' => $this->content,
            'date'    => $this->created_at,
            'isRead'  => (bool) $this->is_read,
        ];
        if (in_array($this->type, ['vote', 'fav'], true) && (int) $this->reference_id > 0) {
            $data['entryId'] = (int) $this->reference_id;
        }
        if ($this->type === 'entry_moved' && (int) $this->reference_id > 0) {
            $data['titleId'] = (int) $this->reference_id;
            $target = Title::find((int) $this->reference_id);
            if ($target) {
                $data['title'] = $target->title;
                $data['slug'] = $target->slug;
            }
        }
        return $data;
    }
}
