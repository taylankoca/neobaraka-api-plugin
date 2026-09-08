<?php namespace Livstag\Neobaraka\Models;

use Model;

/**
 * Model
 */
class User extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    use \October\Rain\Database\Traits\SoftDelete;

    use \October\Rain\Database\Traits\Purgeable;

    protected $dates = ['deleted_at'];
    protected $purgeable = ['password_confirmation'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'livstag_neobaraka_users';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $hasMany = [
        'titles'            => [Title::class, 'key' => 'created_by'],
        'entries'           => [Entry::class, 'key' => 'author_id'],
        'votes'             => [EntryVote::class, 'key' => 'user_id'],
        'favorites'         => [Favorite::class, 'key' => 'user_id'],
        'sent_messages'     => [Message::class, 'key' => 'sender_id'],
        'received_messages' => [Message::class, 'key' => 'receiver_id'],
        'notifications'     => [Notification::class, 'key' => 'user_id'],
        'follows'           => [Follower::class, 'key' => 'follower_id'],
        'followers'         => [Follower::class, 'key' => 'followed_id'],
    ];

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

    public static function getRoleOptions()
    {
        return [
            'yazar'     => 'livstag.neobaraka::lang.neobaraka.role_yazar',
            'moderator' => 'livstag.neobaraka::lang.neobaraka.role_moderator',
            'admin'     => 'livstag.neobaraka::lang.neobaraka.role_admin',
        ];
    }

    /**
     * Hash only plain-text passwords. Already-bcrypt values (backend save /
     * model hydration) must not be hashed again.
     */
    public function setPasswordAttribute($value)
    {
        if ($value === null || $value === '') {
            return;
        }

        if ($this->isPasswordHashed($value)) {
            $this->attributes['password'] = $value;
            return;
        }

        $this->attributes['password'] = \Hash::make($value);
    }

    public function checkPassword($plain)
    {
        $hash = (string) ($this->attributes['password'] ?? '');
        return $hash !== '' && \Hash::check((string) $plain, $hash);
    }

    protected function isPasswordHashed($value)
    {
        return is_string($value)
            && strlen($value) === 60
            && strpos($value, '$2y$') === 0;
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
            'entryCount'     => $this->getEntryCountAttribute(),
            'followerCount'  => $this->getFollowerCountAttribute(),
            'followingCount' => $this->getFollowingCountAttribute(),
        ];
    }
}
