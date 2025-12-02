<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProfileController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['show']),
        ];
    }

    /**
     * Display the user's profile.
     */
    public function show(User $user)
    {
        $posts = $user->posts()->with('user')->orderByDesc('created_at')->paginate(15);
        $followersCount = $user->followers()->count();
        $followingCount = $user->following()->count();
        $isFollowing = auth()->check() && auth()->user()->isFollowing($user);

        return view('profile.show', compact('user', 'posts', 'followersCount', 'followingCount', 'isFollowing'));
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit(User $user)
    {
        // Only allow users to edit their own profile
        if (auth()->user()->id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile in the database.
     */
    public function update(Request $request, User $user)
    {
        // Only allow users to update their own profile
        if (auth()->user()->id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'bio' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update($validated);

        return redirect()->route('profile.show', $user)->with('success', 'Profile updated successfully!');
    }
}
