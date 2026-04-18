<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Models\User;

/**
 * Model
 */
class Follower extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_neobaraka_followers';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Model relationships
     */
    public $belongsTo = [
        'follower' => [User::class, 'key' => 'follower_id'],
        'followed' => [User::class, 'key' => 'followed_id'],
    ];
}
