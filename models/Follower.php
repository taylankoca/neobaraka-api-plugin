<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Takip ilişkisi. (follower_id, followed_id) çifti uniktir.
 */
class Follower extends Model
{
    public $table = 'livstag_neobaraka_followers';

    protected $fillable = ['follower_id', 'followed_id'];

    public $timestamps = false;

    public $belongsTo = [
        'follower' => [User::class, 'key' => 'follower_id'],
        'followed' => [User::class, 'key' => 'followed_id'],
    ];
}
