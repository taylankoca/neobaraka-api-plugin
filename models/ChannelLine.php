<?php namespace Livstag\Neobaraka\Models;

use Model;

class ChannelLine extends Model
{
    public $table = 'livstag_neobaraka_channel_lines';

    public $timestamps = false;

    public $belongsTo = [
        'user' => [User::class, 'key' => 'user_id'],
    ];
}
