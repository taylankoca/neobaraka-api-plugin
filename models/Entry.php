<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Models\Title;
use Livstag\Neobaraka\Models\User;

/**
 * Model
 */
class Entry extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_neobaraka_entries';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    /**
     * @var array Model relationships
     */
    public $belongsTo = [
        'title'  => [Title::class, 'key' => 'title_id'],
        'author' => [User::class, 'key' => 'author_id'],
    ];

    public $hasMany = [
        'votes'     => [EntryVote::class, 'key' => 'entry_id'],
        'favorites' => [Favorite::class, 'key' => 'entry_id'],
    ];

    public function getVoteScoreAttribute()
    {
        $up   = EntryVote::where('entry_id', $this->id)->where('vote_type', 'up')->count();
        $down = EntryVote::where('entry_id', $this->id)->where('vote_type', 'down')->count();
        return $up - $down;
    }

    public function toPublicArray()
    {
        $author = $this->author;
        return [
            'id'             => (int) $this->id,
            'content'        => $this->content,
            'author'         => $author ? $author->username : null,
            'authorDept'     => $author ? $author->dept : null,
            'authorGradYear' => $author ? $author->grad_year : null,
            'date'           => $this->created_at,
            'votes'          => $this->getVoteScoreAttribute(),
        ];
    }
}
