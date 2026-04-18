<?php namespace Livstag\Neobaraka\Models;

use Hash;
use Model;

/**
 * NeoBaraka kullanıcısı (yazar).
 *
 * username üniktir ve public profil slug'ı olarak kullanılır.
 * password sanal alanı set edildiğinde otomatik olarak hashlenip
 * password_hash kolonuna yazılır.
 */
class User extends Model
{
    use \October\Rain\Database\Traits\Validation;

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

    protected $hidden = ['password_hash', 'password', 'password_confirmation'];

    public $rules = [
        'username' => 'required|alpha_dash|min:3|max:50|unique:livstag_neobaraka_users',
        'email'    => 'required|email|max:255|unique:livstag_neobaraka_users',
        'password' => 'sometimes|required_with:password_confirmation|min:6|confirmed',
        'role'     => 'required|in:yazar,moderator,admin',
    ];

    public $customMessages = [];

    public $hasMany = [
        'titles'           => [Title::class, 'key' => 'created_by'],
        'entries'          => [Entry::class, 'key' => 'author_id'],
        'votes'            => [EntryVote::class, 'key' => 'user_id'],
        'favorites'        => [Favorite::class, 'key' => 'user_id'],
        'sent_messages'    => [Message::class, 'key' => 'sender_id'],
        'received_messages' => [Message::class, 'key' => 'receiver_id'],
        'notifications'    => [Notification::class, 'key' => 'user_id'],
        'follows'          => [Follower::class, 'key' => 'follower_id'],
        'followers'        => [Follower::class, 'key' => 'followed_id'],
    ];

    /**
     * Update / create öncesi unique kuralları "kendisini hariç tut"
     * şekilde güncellenir.
     */
    public function beforeValidate()
    {
        if ($this->exists) {
            $this->rules['username'] = 'required|alpha_dash|min:3|max:50|unique:livstag_neobaraka_users,username,' . $this->id;
            $this->rules['email']    = 'required|email|max:255|unique:livstag_neobaraka_users,email,' . $this->id;
        }
    }

    /**
     * "password" sanal alanını alıp password_hash'e yazar.
     * Boşsa hashlemez (varolan parolayı korur).
     */
    public function setPasswordAttribute($value)
    {
        if ($value === null || $value === '') {
            return;
        }
        $this->attributes['password_hash'] = Hash::make($value);
    }

    public function setPasswordConfirmationAttribute($value)
    {
    }

    public function getEntryCountAttribute()
    {
        return Entry::where('author_id', $this->id)->count();
    }

    public function getFollowerCountAttribute()
    {
        return Follower::where('followed_id', $this->id)->count();
    }

    public function getFollowingCountAttribute()
    {
        return Follower::where('follower_id', $this->id)->count();
    }

    public function entryCount()
    {
        return $this->getEntryCountAttribute();
    }

    public function followerCount()
    {
        return $this->getFollowerCountAttribute();
    }

    public function followingCount()
    {
        return $this->getFollowingCountAttribute();
    }

    public static function getRoleOptions()
    {
        return [
            'yazar'     => 'livstag.neobaraka::lang.users.role_yazar',
            'moderator' => 'livstag.neobaraka::lang.users.role_moderator',
            'admin'     => 'livstag.neobaraka::lang.users.role_admin',
        ];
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
