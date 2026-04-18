<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Kullanıcının yıldızladığı entry'ler.
 * (user_id, entry_id) çifti uniktir.
 */
class Favorite extends Model
{
    public $table = 'livstag_neobaraka_favorites';

    protected $fillable = ['user_id', 'entry_id'];

    public $timestamps = false;

    public $belongsTo = [
        'user'  => [User::class, 'key' => 'user_id'],
        'entry' => [Entry::class, 'key' => 'entry_id'],
    ];
}
