<?php namespace Livstag\Neobaraka\Models;

use Model;

class TrafficLog extends Model
{
    public $table = 'livstag_neobaraka_traffic_logs';

    public $timestamps = false;

    protected $guarded = ['*'];

    public $belongsTo = [
        'user' => [User::class, 'key' => 'user_id'],
    ];
}
