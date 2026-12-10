<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Classes\ApiResponse;
use Livstag\Neobaraka\Classes\Avatars;
use Livstag\Neobaraka\Classes\EntryText;

/**
 * A comment written on somebody's NeoBook page.
 */
class ProfileComment extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at', 'purged_at'];
    public $table = 'livstag_neobaraka_profile_comments';
    public $rules = [];

    public $belongsTo = [
        'profile' => [User::class, 'key' => 'profile_id'],
        'author'  => [User::class, 'key' => 'author_id'],
    ];

    public function beforeSave()
    {
        $this->content = EntryText::lower($this->content);
    }

    public function toPublicArray($viewerId = 0)
    {
        $author = $this->author;
        $viewerId = (int) $viewerId;
        return [
            'id'           => (int) $this->id,
            'content'      => $this->content,
            'author'       => $author ? ApiResponse::decodeLabel($author->username) : null,
            'authorAvatar' => $author ? Avatars::urlFor($author->id) : null,
            'date'         => $this->created_at,
            'mine'         => $viewerId > 0 && (int) $this->author_id === $viewerId,
            'canDelete'    => $viewerId > 0 && ((int) $this->author_id === $viewerId || (int) $this->profile_id === $viewerId),
        ];
    }
}
