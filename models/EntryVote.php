<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Models\Entry;
use Livstag\Neobaraka\Models\User;

/**
 * Model
 */
class EntryVote extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_neobaraka_entry_votes';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Model relationships
     */
    public $belongsTo = [
        'entry' => [Entry::class, 'key' => 'entry_id'],
        'user'  => [User::class, 'key' => 'user_id'],
    ];
}
