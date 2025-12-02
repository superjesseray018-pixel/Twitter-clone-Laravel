@extends('layouts.app')

@section('page-title', 'Edit Post')

@section('content')
    <div class="p-4 max-w-2xl">
        <h1 class="text-2xl font-bold mb-6">Edit Post</h1>

        <form action="{{ route('posts.update', $post) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Post Content</label>
                <textarea name="content" 
                          id="content"
                          rows="8" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          required>{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
                <p class="text-gray-500 text-sm mt-2">280 characters max</p>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-600 transition">
                    Update Post
                </button>
                <a href="{{ route('posts.show', $post) }}" class="bg-gray-200 text-gray-800 px-6 py-2 rounded-full font-bold hover:bg-gray-300 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
