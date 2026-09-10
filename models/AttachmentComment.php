<?php namespace Livstag\Neobaraka\Models;

use Model;

class AttachmentComment extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $table = 'livstag_neobaraka_attachment_comments';
    public $rules = [];

    public $belongsTo = [
        'attachment' => [EntryAttachment::class, 'key' => 'attachment_id'],
        'user'       => [User::class, 'key' => 'user_id'],
    ];

    public function toPublicArray()
    {
        return [
            'id'      => (int) $this->id,
            'content' => $this->content,
            'author'  => $this->user ? $this->user->username : null,
            'date'    => $this->created_at,
        ];
    }
}
