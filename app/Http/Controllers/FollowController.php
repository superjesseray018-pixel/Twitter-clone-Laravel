<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;

class FollowController extends Controller
{
    /**
     * Toggle follow on a user
     */
    public function toggle(User $user): RedirectResponse
    {
        auth()->user()->toggleFollow($user);

        $message = auth()->user()->isFollowing($user) ? 'Now following!' : 'Unfollowed!';

        return back()->with('success', $message);
    }
}
