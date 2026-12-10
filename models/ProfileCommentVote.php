<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Vote on a NeoProfile wall comment.
 */
class ProfileCommentVote extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $table = 'livstag_neobaraka_profile_comment_votes';
    public $rules = [];

    public $belongsTo = [
        'comment' => [ProfileComment::class, 'key' => 'comment_id'],
        'user'    => [User::class, 'key' => 'user_id'],
    ];
}
