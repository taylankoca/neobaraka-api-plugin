<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Models\Entry;
use Livstag\Neobaraka\Models\User;

/**
 * Model
 */
class Favorite extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_neobaraka_favorites';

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
        'entry' => [Entry::class, 'key' => 'entry_id'],
    ];
}
