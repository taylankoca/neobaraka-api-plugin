<?php namespace Livstag\Neobaraka\Models;

use Model;
use Livstag\Neobaraka\Classes\PhotoStore;

class EntryAttachment extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $table = 'livstag_neobaraka_entry_attachments';
    public $rules = [];

    public $belongsTo = [
        'entry'  => [Entry::class, 'key' => 'entry_id'],
        'author' => [User::class, 'key' => 'author_id'],
    ];

    public $hasMany = [
        'comments' => [AttachmentComment::class, 'key' => 'attachment_id'],
        'views'    => [AttachmentView::class, 'key' => 'attachment_id'],
    ];

    public static function getKindOptions()
    {
        return [
            'image' => 'livstag.neobaraka::lang.neobaraka.kind_image',
            'file'  => 'livstag.neobaraka::lang.neobaraka.kind_file',
            'link'  => 'livstag.neobaraka::lang.neobaraka.kind_link',
        ];
    }

    public function fileUrl()
    {
        if ($this->kind === 'link') {
            return $this->url;
        }
        return '/api/v1/attachments/' . $this->id . '/file';
    }

    public function toListArray($n = 0)
    {
        return [
            'id'           => (int) $this->id,
            'n'            => (int) $n,
            'kind'         => $this->kind,
            'url'          => $this->fileUrl(),
            'name'         => $this->kind === 'file' ? $this->url : null,
            'mime'         => $this->mime,
            'caption'      => $this->caption,
            'date'         => $this->created_at,
            'commentCount' => AttachmentComment::where('attachment_id', $this->id)->count(),
            'viewCount'    => AttachmentView::where('attachment_id', $this->id)->count(),
        ];
    }

    public function toPublicArray($includeViewers = false, $n = 0)
    {
        $data = $this->toListArray($n);
        $data['comments'] = [];
        $comments = $this->relationLoaded('comments')
            ? $this->comments
            : AttachmentComment::with('user')->where('attachment_id', $this->id)->orderBy('id')->get();
        foreach ($comments as $comment) {
            $data['comments'][] = $comment->toPublicArray();
        }
        if ($includeViewers) {
            $data['viewers'] = [];
            $views = $this->relationLoaded('views')
                ? $this->views
                : AttachmentView::with('viewer')->where('attachment_id', $this->id)->orderByDesc('id')->get();
            foreach ($views as $view) {
                $data['viewers'][] = [
                    'username' => $view->viewer ? $view->viewer->username : null,
                    'date'     => $view->created_at,
                ];
            }
        }
        return $data;
    }

    public function deleteFile()
    {
        if ($this->filename) {
            PhotoStore::deleteAttachmentFile($this->filename);
        }
    }
}
