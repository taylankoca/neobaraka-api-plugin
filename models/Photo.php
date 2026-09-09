<?php namespace Livstag\Neobaraka\Models;

use Model;

class Photo extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $table = 'livstag_neobaraka_photos';
    public $rules = [];

    public $belongsTo = [
        'user' => [User::class, 'key' => 'user_id'],
    ];

    public $hasMany = [
        'comments' => [PhotoComment::class, 'key' => 'photo_id'],
        'views'    => [PhotoView::class, 'key' => 'photo_id'],
    ];

    public function url()
    {
        return '/api/v1/photos/' . $this->id . '/file';
    }

    public function toListArray()
    {
        return [
            'id'           => (int) $this->id,
            'url'          => $this->url(),
            'caption'      => $this->caption,
            'date'         => $this->created_at,
            'commentCount' => PhotoComment::where('photo_id', $this->id)->count(),
            'viewCount'    => PhotoView::where('photo_id', $this->id)->count(),
            'author'       => $this->user ? $this->user->username : null,
        ];
    }

    public function toPublicArray($includeViewers = false)
    {
        $data = [
            'id'           => (int) $this->id,
            'url'          => $this->url(),
            'caption'      => $this->caption,
            'date'         => $this->created_at,
            'commentCount' => PhotoComment::where('photo_id', $this->id)->count(),
            'viewCount'    => PhotoView::where('photo_id', $this->id)->count(),
            'author'       => $this->user ? $this->user->username : null,
            'comments'     => [],
        ];

        $comments = $this->relationLoaded('comments')
            ? $this->comments
            : PhotoComment::with('user')->where('photo_id', $this->id)->orderBy('id')->get();

        foreach ($comments as $comment) {
            $data['comments'][] = $comment->toPublicArray();
        }

        if ($includeViewers) {
            $data['viewers'] = [];
            $views = $this->relationLoaded('views')
                ? $this->views
                : PhotoView::with('viewer')->where('photo_id', $this->id)->orderByDesc('id')->get();
            foreach ($views as $view) {
                $data['viewers'][] = [
                    'username' => $view->viewer ? $view->viewer->username : null,
                    'date'     => $view->created_at,
                ];
            }
        }

        return $data;
    }
}
