<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Models\User;

/**
 * Model
 */
class Title extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;
    
    use \October\Rain\Database\Traits\Sluggable;

    protected $dates = ['deleted_at'];
    protected $slugs = ['slug' => 'title'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_neobaraka_titles';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Model relationships
     */
    public $belongsTo = [
        'creator' => [User::class, 'key' => 'created_by'],
    ];

    public $hasMany = [
        'entries' => [Entry::class, 'key' => 'title_id'],
    ];

    public function getEntryCountAttribute()
    {
        return Entry::where('title_id', $this->id)->count();
    }
}
