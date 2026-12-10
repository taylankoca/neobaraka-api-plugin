<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Favorite bookmark for a NeoProfile wall comment.
 */
class ProfileCommentFavorite extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $table = 'livstag_neobaraka_profile_comment_favorites';
    public $rules = [];

    public $belongsTo = [
        'user'    => [User::class, 'key' => 'user_id'],
        'comment' => [ProfileComment::class, 'key' => 'comment_id'],
    ];
}
