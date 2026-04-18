<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Takip ilişkisi. (follower_id, followed_id) çifti uniktir.
 */
class Follower extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'livstag_neobaraka_followers';

    protected $fillable = ['follower_id', 'followed_id'];

    public $rules = [
        'follower_id' => 'required|integer|exists:livstag_neobaraka_users,id',
        'followed_id' => 'required|integer|exists:livstag_neobaraka_users,id|different:follower_id',
    ];

    public $belongsTo = [
        'follower' => [User::class, 'key' => 'follower_id'],
        'followed' => [User::class, 'key' => 'followed_id'],
    ];
}
