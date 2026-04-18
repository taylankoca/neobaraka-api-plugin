<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Bir başlığın altına yazar tarafından girilen içerik.
 */
class Entry extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'livstag_neobaraka_entries';

    protected $fillable = ['title_id', 'author_id', 'content'];

    public $rules = [
        'title_id'  => 'required|integer|exists:livstag_neobaraka_titles,id',
        'author_id' => 'required|integer|exists:livstag_neobaraka_users,id',
        'content'   => 'required|min:1|max:10000',
    ];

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
        $up = EntryVote::where('entry_id', $this->id)->where('vote_type', 'up')->count();
        $down = EntryVote::where('entry_id', $this->id)->where('vote_type', 'down')->count();
        return $up - $down;
    }

    public function voteScore()
    {
        return $this->getVoteScoreAttribute();
    }

    public function getContentExcerptAttribute()
    {
        return mb_substr((string) $this->content, 0, 80) . (mb_strlen((string) $this->content) > 80 ? '…' : '');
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
            'votes'          => $this->voteScore(),
        ];
    }
}
