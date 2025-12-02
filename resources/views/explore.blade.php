@extends('layouts.app')

@section('page-title', 'Explore')

@section('content')
    <div class="border-b border-gray-200 p-4">
        <h2 class="text-2xl font-bold">Explore</h2>
        <p class="text-gray-500">Discover what's trending</p>
    </div>

    <div class="p-4">
        <div class="mb-4">
            <input type="text" placeholder="Search Twitter" class="w-full px-4 py-3 rounded-full bg-gray-100 outline-none focus:bg-white focus:ring-2 focus:ring-blue-500">
        </div>
    </div>

    <!-- Trending Posts -->
    <div>
        @forelse($posts as $post)
            <div class="border-b border-gray-200 p-4 hover:bg-gray-50 transition cursor-pointer group">
                <div class="flex space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center space-x-2">
                            <a href="#" class="font-bold hover:underline">{{ $post->user->name }}</a>
                            <span class="text-gray-500">@{{ strtolower(str_replace(' ', '', $post->user->name)) }}</span>
                            <span class="text-gray-500">·</span>
                            <span class="text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        <a href="{{ route('posts.show', $post) }}" class="block">
                            <p class="text-base text-gray-900 mt-2 whitespace-pre-wrap break-words">{{ $post->content }}</p>
                        </a>

                        <div class="flex text-gray-500 mt-4 space-x-8 text-sm max-w-md">
                            <div class="flex items-center space-x-2 hover:text-blue-500 group cursor-pointer">
                                <i class="far fa-comment"></i>
                                <span>{{ $post->comments()->count() }}</span>
                            </div>
                            <div class="flex items-center space-x-2 hover:text-green-500 group cursor-pointer">
                                <i class="fas fa-retweet"></i>
                                <span>0</span>
                            </div>
                            <form action="{{ route('likes.toggle', $post) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="flex items-center space-x-2 hover:text-red-500 group">
                                    <i class="far fa-heart"></i>
                                    <span>{{ $post->likes()->count() }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center h-64">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-xl">No posts found</p>
            </div>
        @endforelse
    </div>

    @if($posts->hasPages())
        <div class="p-4 border-t border-gray-200">
            {{ $posts->links() }}
        </div>
    @endif
@endsection
