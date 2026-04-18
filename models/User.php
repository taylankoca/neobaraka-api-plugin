<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * NeoBaraka kullanıcısı (yazar).
 *
 * Şema için bkz. database-design.md §1 users.
 * username üniktir ve public profil slug'ı olarak kullanılır.
 */
class User extends Model
{
    public $table = 'livstag_neobaraka_users';

    protected $fillable = [
        'username',
        'email',
        'password_hash',
        'full_name',
        'dept',
        'grad_year',
        'bio',
        'role',
    ];

    protected $hidden = ['password_hash'];

    public $timestamps = false;

    public $hasMany = [
        'titles'        => [Title::class, 'key' => 'created_by'],
        'entries'       => [Entry::class, 'key' => 'author_id'],
        'votes'         => [EntryVote::class, 'key' => 'user_id'],
        'favorites'     => [Favorite::class, 'key' => 'user_id'],
        'sent_messages' => [Message::class, 'key' => 'sender_id'],
        'received_messages' => [Message::class, 'key' => 'receiver_id'],
        'notifications' => [Notification::class, 'key' => 'user_id'],
    ];

    public function entryCount()
    {
        return Entry::where('author_id', $this->id)->count();
    }

    public function followerCount()
    {
        return Follower::where('followed_id', $this->id)->count();
    }

    public function followingCount()
    {
        return Follower::where('follower_id', $this->id)->count();
    }

    public function toPublicArray()
    {
        return [
            'id'             => (int) $this->id,
            'username'       => $this->username,
            'fullName'       => $this->full_name,
            'dept'           => $this->dept,
            'gradYear'       => $this->grad_year,
            'bio'            => $this->bio,
            'entryCount'     => $this->entryCount(),
            'followerCount'  => $this->followerCount(),
            'followingCount' => $this->followingCount(),
        ];
    }
}
