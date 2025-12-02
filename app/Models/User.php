<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
        protected $fillable = [
            'name',
            'email',
            'password',
            'bio',
            'location',
        ];    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

        /**
         * Get the attributes that should be cast.
         *
         * @return array<string, string>
         */
        protected function casts(): array
        {
            return [
                'email_verified_at' => 'datetime',
                'password' => 'hashed',
            ];
        }

        /**
         * Get all posts created by this user
         */
        public function posts()
        {
            return $this->hasMany(Post::class);
        }

        /**
         * Get all comments created by this user
         */
        public function comments()
        {
            return $this->hasMany(Comment::class);
        }

        /**
         * Get all posts liked by this user
         */
        public function likedPosts()
        {
            return $this->belongsToMany(Post::class, 'likes');
        }

        /**
         * Get users that follow this user
         */
        public function followers()
        {
            return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
        }

        /**
         * Get users that this user follows
         */
        public function following()
        {
            return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
        }

        /**
         * Check if this user is following another user
         */
        public function isFollowing(User $user): bool
        {
            return $this->following()->where('following_id', $user->id)->exists();
        }

        /**
         * Toggle follow relationship
         */
        public function toggleFollow(User $user): void
        {
            if ($this->isFollowing($user)) {
                $this->following()->detach($user);
            } else {
                $this->following()->attach($user);
            }
        }
    }