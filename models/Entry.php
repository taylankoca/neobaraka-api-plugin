<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Classes\EntryText;
use Livstag\Neobaraka\Classes\JwtAuth;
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

    public function setContentAttribute($value)
    {
        $this->attributes['content'] = EntryText::lower((string) $value);
    }

    /**
     * @var array Model relationships
     */
    public $belongsTo = [
        'title'  => [Title::class, 'key' => 'title_id'],
        'author' => [User::class, 'key' => 'author_id'],
    ];

    public $hasMany = [
        'votes'        => [EntryVote::class, 'key' => 'entry_id'],
        'favorites'    => [Favorite::class, 'key' => 'entry_id'],
        'attachments'  => [EntryAttachment::class, 'key' => 'entry_id', 'order' => 'id asc'],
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

    public static function attachEditRanges($entries)
    {
        $ids = [];
        foreach ($entries as $entry) {
            $ids[] = (int) $entry->id;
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

        foreach ($entries as $entry) {
            $row = isset($rows[$entry->id]) ? $rows[$entry->id] : null;
            $entry->setAttribute('first_edited_at', $row ? $row->first_edited_at : null);
            $entry->setAttribute('last_edited_at', $row ? $row->last_edited_at : null);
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

    public static function isoUtc($value)
    {
        if (!$value) {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return gmdate('Y-m-d\TH:i:s\Z', $value->getTimestamp());
        }
        $ts = strtotime((string) $value);
        if ($ts === false) {
            return null;
        }
        return gmdate('Y-m-d\TH:i:s\Z', $ts);
    }

    public function isAnonymous()
    {
        return (int) $this->is_anonymous === 1;
    }

    protected static $avatarMemo = [];

    /**
     * Profile picture = the author's most recent album photo (null when none).
     */
    public static function avatarUrlFor($userId)
    {
        $userId = (int) $userId;
        if (!array_key_exists($userId, self::$avatarMemo)) {
            $photoId = Photo::where('user_id', $userId)->orderByDesc('id')->value('id');
            self::$avatarMemo[$userId] = $photoId ? '/api/v1/photos/' . (int) $photoId . '/file' : null;
        }
        return self::$avatarMemo[$userId];
    }

    public function toPublicArray()
    {
        $author = $this->author;
        $hidden = $this->isAnonymous();
        $viewerId = JwtAuth::optionalUserId();
        $revisionCount = array_key_exists('revision_history_count', $this->attributes)
            ? (int) $this->attributes['revision_history_count']
            : $this->revision_history()->count();

        list($firstEditedAt, $lastEditedAt) = $this->editRangePair();
        if (!$lastEditedAt && $revisionCount > 0) {
            $lastEditedAt = $this->updated_at;
        }

        $attachments = [];
        $rows = $this->relationLoaded('attachments')
            ? $this->attachments
            : EntryAttachment::where('entry_id', $this->id)->orderBy('id')->get();
        $n = 1;
        foreach ($rows as $att) {
            $attachments[] = $att->toListArray($n);
            $n++;
        }

        return [
            'id'             => (int) $this->id,
            'content'        => $this->content,
            'author'         => (!$hidden && $author) ? $author->username : null,
            'authorDept'     => (!$hidden && $author) ? $author->dept : null,
            'authorGradYear' => (!$hidden && $author) ? $author->grad_year : null,
            'authorAvatar'   => (!$hidden && $author) ? self::avatarUrlFor($author->id) : null,
            'anonymous'      => $hidden,
            'mine'           => $viewerId && (int) $this->author_id === (int) $viewerId,
            'date'           => $this->created_at,
            'updatedAt'      => $this->updated_at,
            'firstEditedAt'  => self::isoUtc($firstEditedAt),
            'lastEditedAt'   => self::isoUtc($lastEditedAt),
            'votes'          => $this->getVoteScoreAttribute(),
            'revisionCount'  => $revisionCount,
            'attachments'    => $attachments,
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
