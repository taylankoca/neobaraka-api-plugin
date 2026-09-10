<?php namespace Livstag\Neobaraka\Models;

use Model;

class AttachmentView extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $table = 'livstag_neobaraka_attachment_views';
    public $rules = [];

    public $belongsTo = [
        'attachment' => [EntryAttachment::class, 'key' => 'attachment_id'],
        'viewer'     => [User::class, 'key' => 'viewer_id'],
    ];
}
