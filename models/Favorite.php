<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Kullanıcının yıldızladığı entry'ler.
 * (user_id, entry_id) çifti uniktir.
 */
class Favorite extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'livstag_neobaraka_favorites';

    protected $fillable = ['user_id', 'entry_id'];

    public $rules = [
        'user_id'  => 'required|integer|exists:livstag_neobaraka_users,id',
        'entry_id' => 'required|integer|exists:livstag_neobaraka_entries,id',
    ];

    public $belongsTo = [
        'user'  => [User::class, 'key' => 'user_id'],
        'entry' => [Entry::class, 'key' => 'entry_id'],
    ];
}
