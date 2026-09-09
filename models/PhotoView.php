<?php namespace Livstag\Neobaraka\Models;

use Model;

class PhotoView extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $table = 'livstag_neobaraka_photo_views';
    public $rules = [];

    public $belongsTo = [
        'photo'  => [Photo::class, 'key' => 'photo_id'],
        'viewer' => [User::class, 'key' => 'viewer_id'],
    ];
}
