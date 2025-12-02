@extends('layouts.app')

@section('page-title', $user->name)

@section('content')
    <!-- Profile Header -->
    <div class="border-b border-gray-200">
        <!-- Cover Photo Placeholder -->
        <div class="h-48 bg-gradient-to-r from-blue-400 to-blue-600"></div>

        <!-- Profile Info -->
        <div class="px-4 pb-4">
            <!-- Avatar & Actions -->
            <div class="flex justify-between items-start -mt-16 mb-4">
                <div class="w-32 h-32 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white text-5xl font-bold border-4 border-white">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                @if(auth()->check())
                    @if(auth()->user()->id === $user->id)
                        <a href="{{ route('profile.edit', $user) }}" class="mt-2 px-6 py-2 border-2 border-blue-500 text-blue-500 rounded-full font-bold hover:bg-blue-50 transition">
                            Edit Profile
                        </a>
                    @else
                        <form action="{{ route('users.follow', $user) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="px-6 py-2 {{ $isFollowing ? 'border-2 border-blue-500 text-blue-500 hover:bg-blue-50' : 'bg-blue-500 text-white hover:bg-blue-600' }} rounded-full font-bold transition">
                                {{ $isFollowing ? 'Following' : 'Follow' }}
                            </button>
                        </form>
                    @endif
                @endif
            </div>

            <!-- User Info -->
            <div>
                <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
                <p class="text-gray-500">@{{ strtolower(str_replace(' ', '', $user->name)) }}</p>

                @if($user->bio)
                    <p class="text-gray-700 mt-2">{{ $user->bio }}</p>
                @endif

                @if($user->location)
                    <p class="text-gray-500 mt-1">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $user->location }}
                    </p>
                @endif

                <!-- Stats -->
                <div class="flex space-x-8 mt-4 text-gray-500 border-t border-gray-200 pt-4">
                    <div>
                        <span class="font-bold text-black">{{ $user->posts()->count() }}</span>
                        <span>Posts</span>
                    </div>
                    <div>
                        <span class="font-bold text-black">{{ $followingCount }}</span>
                        <span>Following</span>
                    </div>
                    <div>
                        <span class="font-bold text-black">{{ $followersCount }}</span>
                        <span>Followers</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts Section -->
    <div class="border-b border-gray-200 p-4">
        <h3 class="text-xl font-bold">Posts</h3>
    </div>

    @forelse($posts as $post)
        <div class="border-b border-gray-200 p-4 hover:bg-gray-50 transition cursor-pointer group">
            <div class="flex space-x-3">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('profile.show', $post->user) }}" class="font-bold hover:underline">{{ $post->user->name }}</a>
                        <span class="text-gray-500">@{{ strtolower(str_replace(' ', '', $post->user->name)) }}</span>
                        <span class="text-gray-500">·</span>
                        <span class="text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</span>
                    </div>

                    <a href="{{ route('posts.show', $post) }}" class="block">
                        <p class="text-base text-gray-900 mt-2 whitespace-pre-wrap break-words">{{ $post->content }}</p>
                    </a>

                    <!-- Stats -->
                    <div class="flex text-gray-500 mt-4 space-x-8 text-sm max-w-md">
                        <div class="flex items-center space-x-2 hover:text-blue-500 group cursor-pointer">
                            <div class="group-hover:bg-blue-100 p-2 rounded-full">
                                <i class="far fa-comment"></i>
                            </div>
                            <span>{{ $post->comments()->count() }}</span>
                        </div>

                        <div class="flex items-center space-x-2 hover:text-green-500 group cursor-pointer">
                            <div class="group-hover:bg-green-100 p-2 rounded-full">
                                <i class="fas fa-retweet"></i>
                            </div>
                            <span>0</span>
                        </div>

                        <form action="{{ route('likes.toggle', $post) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center space-x-2 hover:text-red-500 group">
                                <div class="group-hover:bg-red-100 p-2 rounded-full">
                                    <i class="far fa-heart like-btn {{ $post->isLikedBy(auth()->user()) ? 'liked fas' : 'far' }}"></i>
                                </div>
                                <span>{{ $post->likes()->count() }}</span>
                            </button>
                        </form>

                        <div class="flex items-center space-x-2 hover:text-blue-500 group cursor-pointer">
                            <div class="group-hover:bg-blue-100 p-2 rounded-full">
                                <i class="far fa-share"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Actions (only for post owner) -->
                    @if(auth()->check() && auth()->user()->id === $post->user_id)
                        <div class="flex justify-end space-x-2 mt-2 opacity-0 group-hover:opacity-100 transition">
                            <a href="{{ route('posts.edit', $post) }}" class="text-blue-500 hover:text-blue-600 p-2 hover:bg-blue-100 rounded-full">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 p-2 hover:bg-red-100 rounded-full">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="flex flex-col items-center justify-center h-64">
            <i class="fas fa-feather text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-xl">No posts yet</p>
        </div>
    @endforelse

    @if($posts->hasPages())
        <div class="p-4 border-t border-gray-200">
            {{ $posts->links() }}
        </div>
    @endif
@endsection
