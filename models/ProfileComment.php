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
    use \October\Rain\Database\Traits\Revisionable;

    protected $dates = ['deleted_at', 'purged_at'];
    protected $revisionable = ['content'];
    public $revisionableLimit = 100;
    public $table = 'livstag_neobaraka_profile_comments';
    public $rules = [];

    public static $revisionEditorId = null;

    public $belongsTo = [
        'profile' => [User::class, 'key' => 'profile_id'],
        'author'  => [User::class, 'key' => 'author_id'],
    ];

    public $hasMany = [
        'votes'     => [ProfileCommentVote::class, 'key' => 'comment_id'],
        'favorites' => [ProfileCommentFavorite::class, 'key' => 'comment_id'],
    ];

    public $morphMany = [
        'revision_history' => [\System\Models\Revision::class, 'name' => 'revisionable'],
    ];

    public function beforeSave()
    {
        $this->content = EntryText::lower($this->content);
    }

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
        $up   = ProfileCommentVote::where('comment_id', $this->id)->where('vote_type', 'up')->count();
        $down = ProfileCommentVote::where('comment_id', $this->id)->where('vote_type', 'down')->count();
        return $up - $down;
    }

    public static function attachEditRanges($comments)
    {
        $ids = [];
        foreach ($comments as $comment) {
            $ids[] = (int) $comment->id;
        }
        $ids = array_values(array_unique(array_filter($ids)));
        if (!$ids) {
            return;
        }

        $type = (new static)->getMorphClass();
        $rows = \System\Models\Revision::query()
            ->where('revisionable_type', $type)
            ->whereIn('revisionable_id', $ids)
            ->groupBy('revisionable_id')
            ->selectRaw('revisionable_id, MIN(created_at) as first_edited_at, MAX(created_at) as last_edited_at')
            ->get()
            ->keyBy('revisionable_id');

        foreach ($comments as $comment) {
            $row = isset($rows[$comment->id]) ? $rows[$comment->id] : null;
            $comment->setAttribute('first_edited_at', $row ? $row->first_edited_at : null);
            $comment->setAttribute('last_edited_at', $row ? $row->last_edited_at : null);
        }
    }

    protected function editRangePair()
    {
        if (array_key_exists('first_edited_at', $this->attributes) || array_key_exists('last_edited_at', $this->attributes)) {
            return [
                $this->attributes['first_edited_at'] ?? null,
                $this->attributes['last_edited_at'] ?? null,
            ];
        }

        $row = $this->revision_history()
            ->selectRaw('MIN(created_at) as first_edited_at, MAX(created_at) as last_edited_at')
            ->first();

        return [
            $row ? $row->first_edited_at : null,
            $row ? $row->last_edited_at : null,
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

    public function toPublicArray($viewerId = 0, $favoritedIds = null)
    {
        $author = $this->author;
        $viewerId = (int) $viewerId;
        $revisionCount = array_key_exists('revision_history_count', $this->attributes)
            ? (int) $this->attributes['revision_history_count']
            : $this->revision_history()->count();

        list($firstEditedAt, $lastEditedAt) = $this->editRangePair();
        if (!$lastEditedAt && $revisionCount > 0) {
            $lastEditedAt = $this->updated_at;
        }

        if (is_array($favoritedIds)) {
            $favorited = in_array((int) $this->id, $favoritedIds, true);
        } else {
            $favorited = $viewerId > 0 && ProfileCommentFavorite::where('user_id', $viewerId)
                ->where('comment_id', $this->id)
                ->exists();
        }

        return [
            'id'             => (int) $this->id,
            'content'        => $this->content,
            'author'         => $author ? ApiResponse::decodeLabel($author->username) : null,
            'authorDept'     => $author ? $author->dept : null,
            'authorGradYear' => $author ? $author->grad_year : null,
            'authorAvatar'   => $author ? Avatars::urlFor($author->id) : null,
            'date'           => $this->created_at,
            'updatedAt'      => $this->updated_at,
            'firstEditedAt'  => Entry::isoUtc($firstEditedAt),
            'lastEditedAt'   => Entry::isoUtc($lastEditedAt),
            'votes'          => $this->getVoteScoreAttribute(),
            'revisionCount'  => $revisionCount,
            'mine'           => $viewerId > 0 && (int) $this->author_id === $viewerId,
            'canDelete'      => $viewerId > 0 && ((int) $this->author_id === $viewerId || (int) $this->profile_id === $viewerId),
            'favorited'      => $favorited,
        ];
    }
}
