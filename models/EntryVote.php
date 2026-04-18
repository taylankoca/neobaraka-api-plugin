<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Entry oyları. (entry_id, user_id) çifti uniktir.
 * vote_type yalnızca 'up' veya 'down' olabilir.
 */
class EntryVote extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'livstag_neobaraka_entry_votes';

    protected $fillable = ['entry_id', 'user_id', 'vote_type'];

    public $rules = [
        'entry_id'  => 'required|integer|exists:livstag_neobaraka_entries,id',
        'user_id'   => 'required|integer|exists:livstag_neobaraka_users,id',
        'vote_type' => 'required|in:up,down',
    ];

    public $belongsTo = [
        'entry' => [Entry::class, 'key' => 'entry_id'],
        'user'  => [User::class, 'key' => 'user_id'],
    ];

    public static function getVoteTypeOptions()
    {
        return [
            'up'   => 'livstag.neobaraka::lang.entryvotes.vote_up',
            'down' => 'livstag.neobaraka::lang.entryvotes.vote_down',
        ];
    }
}
