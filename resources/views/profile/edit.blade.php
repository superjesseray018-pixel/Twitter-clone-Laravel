@extends('layouts.app')

@section('page-title', 'Edit Profile')

@section('content')
    <div class="max-w-2xl p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Your Profile</h1>

        <form action="{{ route('profile.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-sm font-bold text-gray-700 mb-2">Bio</label>
                <textarea name="bio" id="bio" rows="4" maxlength="500"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('bio', $user->bio) }}</textarea>
                <p class="text-gray-500 text-sm mt-1">{{ strlen(old('bio', $user->bio)) }}/500 characters</p>
                @error('bio')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Location -->
            <div>
                <label for="location" class="block text-sm font-bold text-gray-700 mb-2">Location</label>
                <input type="text" name="location" id="location" value="{{ old('location', $user->location) }}" maxlength="100"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('location')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex space-x-4 pt-4">
                <button type="submit" class="bg-blue-500 text-white px-8 py-2 rounded-full font-bold hover:bg-blue-600 transition">
                    Save Changes
                </button>
                <a href="{{ route('profile.show', $user) }}" class="bg-gray-200 text-gray-800 px-8 py-2 rounded-full font-bold hover:bg-gray-300 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
