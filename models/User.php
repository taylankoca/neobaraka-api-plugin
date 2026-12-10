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

    protected $dates = ['deleted_at', 'email_verified_at', 'terms_accepted_at', 'verify_reminded_at'];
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
        'photos'            => [Photo::class, 'key' => 'user_id'],
    ];

    public function getEntryCountAttribute()
    {
        return Entry::where('author_id', $this->id)->where(function ($query) {
            $query->where('is_anonymous', 0)->orWhereNull('is_anonymous');
        })->count();
    }

    public function getFollowerCountAttribute()
    {
        return Follower::where('followed_id', $this->id)->count();
    }

    public function getFollowingCountAttribute()
    {
        return Follower::where('follower_id', $this->id)->count();
    }

    public function beforeCreate()
    {
        if (!isset($this->attributes['password']) || $this->attributes['password'] === '') {
            $this->password = \Livstag\Neobaraka\Classes\AppMail::makePassword();
        }
    }

    public function hasVerifiedEmail()
    {
        return !empty($this->email_verified_at);
    }

    public function markEmailVerified()
    {
        $this->email_verified_at = date('Y-m-d H:i:s');
        $this->save();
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

    public static function getRelationshipStatusOptions()
    {
        return [
            ''              => '—',
            'single'        => 'livstag.neobaraka::lang.neobaraka.rel_single',
            'relationship'  => 'livstag.neobaraka::lang.neobaraka.rel_relationship',
            'complicated'   => 'livstag.neobaraka::lang.neobaraka.rel_complicated',
            'engaged'       => 'livstag.neobaraka::lang.neobaraka.rel_engaged',
            'married'       => 'livstag.neobaraka::lang.neobaraka.rel_married',
            'open'          => 'livstag.neobaraka::lang.neobaraka.rel_open',
            'looking'       => 'livstag.neobaraka::lang.neobaraka.rel_looking',
        ];
    }

    public static function getLookingForOptions()
    {
        return [
            ''           => '—',
            'friendship' => 'livstag.neobaraka::lang.neobaraka.look_friendship',
            'dating'     => 'livstag.neobaraka::lang.neobaraka.look_dating',
            'serious'    => 'livstag.neobaraka::lang.neobaraka.look_serious',
            'roommate'   => 'livstag.neobaraka::lang.neobaraka.look_roommate',
            'network'    => 'livstag.neobaraka::lang.neobaraka.look_network',
        ];
    }

    public function toPublicArray()
    {
        return [
            'id'                  => (int) $this->id,
            'username'            => \Livstag\Neobaraka\Classes\ApiResponse::decodeLabel($this->username),
            'avatar'              => \Livstag\Neobaraka\Classes\Avatars::urlFor($this->id),
            'fullName'            => $this->full_name,
            'dept'                => $this->dept,
            'gradYear'            => $this->grad_year,
            'bio'                 => $this->bio,
            'relationshipStatus'  => $this->relationship_status,
            'lookingFor'          => $this->looking_for,
            'hometown'            => $this->hometown,
            'dorm'                => $this->dorm,
            'courses'             => $this->courses,
            'quote'               => $this->quote,
            'activities'          => $this->activities,
            'website'             => $this->website,
            'politicalViews'      => $this->political_views,
            'favoriteMusic'       => $this->favorite_music,
            'favoriteBooks'       => $this->favorite_books,
            'favoriteMovies'      => $this->favorite_movies,
            'photoCount'          => Photo::where('user_id', $this->id)->count(),
            'entryCount'          => $this->getEntryCountAttribute(),
            'followerCount'       => $this->getFollowerCountAttribute(),
            'followingCount'      => $this->getFollowingCountAttribute(),
            'emailVerified'       => $this->hasVerifiedEmail(),
        ];
    }
}
