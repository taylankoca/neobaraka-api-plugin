<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Entry oyları. (entry_id, user_id) çifti uniktir.
 * vote_type yalnızca 'up' veya 'down' olabilir.
 */
class EntryVote extends Model
{
    public $table = 'livstag_neobaraka_entry_votes';

    protected $fillable = ['entry_id', 'user_id', 'vote_type'];

    public $timestamps = false;

    public $belongsTo = [
        'entry' => [Entry::class, 'key' => 'entry_id'],
        'user'  => [User::class, 'key' => 'user_id'],
    ];
}
