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
    use \October\Rain\Database\Traits\Revisionable;

    protected $dates = ['deleted_at'];
    protected $revisionable = ['content'];
    public $revisionableLimit = 100;

    public static $revisionEditorId = null;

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

    public $morphMany = [
        'revision_history' => [\System\Models\Revision::class, 'name' => 'revisionable'],
    ];

    public function getRevisionableUser()
    {
        if (self::$revisionEditorId) {
            return self::$revisionEditorId;
        }
        try {
            $admin = \BackendAuth::getUser();
            return $admin ? $admin->id : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getVoteScoreAttribute()
    {
        $up   = EntryVote::where('entry_id', $this->id)->where('vote_type', 'up')->count();
        $down = EntryVote::where('entry_id', $this->id)->where('vote_type', 'down')->count();
        return $up - $down;
    }

    public function toPublicArray()
    {
        $author = $this->author;
        $revisionCount = array_key_exists('revision_history_count', $this->attributes)
            ? (int) $this->attributes['revision_history_count']
            : $this->revision_history()->count();

        return [
            'id'             => (int) $this->id,
            'content'        => $this->content,
            'author'         => $author ? $author->username : null,
            'authorDept'     => $author ? $author->dept : null,
            'authorGradYear' => $author ? $author->grad_year : null,
            'date'           => $this->created_at,
            'updatedAt'      => $this->updated_at,
            'votes'          => $this->getVoteScoreAttribute(),
            'revisionCount'  => $revisionCount,
        ];
    }

    public function revisionsPublicArray()
    {
        $rows = $this->revision_history()->orderByDesc('id')->get();
        $userIds = [];
        foreach ($rows as $row) {
            if ($row->user_id) {
                $userIds[] = (int) $row->user_id;
            }
        }
        $users = $userIds
            ? User::whereIn('id', array_values(array_unique($userIds)))->get()->keyBy('id')
            : collect();

        $items = [];
        foreach ($rows as $row) {
            $uid = (int) $row->user_id;
            $items[] = [
                'id'       => (int) $row->id,
                'field'    => $row->field,
                'oldValue' => $row->old_value,
                'newValue' => $row->new_value,
                'date'     => $row->created_at,
                'username' => isset($users[$uid]) ? $users[$uid]->username : null,
            ];
        }
        return $items;
    }
}
