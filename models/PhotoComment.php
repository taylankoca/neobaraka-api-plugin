<?php namespace Livstag\Neobaraka\Models;

use Model;

class PhotoComment extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $table = 'livstag_neobaraka_photo_comments';
    public $rules = [];

    public $belongsTo = [
        'photo' => [Photo::class, 'key' => 'photo_id'],
        'user'  => [User::class, 'key' => 'user_id'],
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
