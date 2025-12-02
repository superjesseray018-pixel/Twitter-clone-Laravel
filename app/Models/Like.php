<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Like extends Model
{
    protected $fillable = ['user_id', 'post_id'];
    public $timestamps = true;

    /**
     * Get the user who liked
     */
    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Get the post that was liked
     */
    public function post(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
