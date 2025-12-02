<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;

class LikeController extends Controller
{
    /**
     * Toggle like on a post
     */
    public function toggle(Post $post): RedirectResponse
    {
        $user = auth()->user();

        if ($post->isLikedBy($user)) {
            $post->likes()->detach($user);
            $message = 'Like removed!';
        } else {
            $post->likes()->attach($user);
            $message = 'Post liked!';
        }

        return back()->with('success', $message);
    }
}
