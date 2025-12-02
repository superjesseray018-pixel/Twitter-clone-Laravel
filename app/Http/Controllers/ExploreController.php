<?php

namespace App\Http\Controllers;

use App\Models\Post;

class ExploreController extends Controller
{
    public function index()
    {
        // Get trending posts (ordered by likes count)
        $posts = Post::withCount('likes')
            ->with('user')
            ->orderByDesc('likes_count')
            ->paginate(15);

        return view('explore', compact('posts'));
    }
}
