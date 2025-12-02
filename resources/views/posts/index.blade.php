@extends('layouts.app')

@section('page-title', 'Home')

@section('content')
    <!-- Compose Tweet -->
    <div class="border-b border-gray-200 p-4 hover:bg-gray-50 transition">
        <div class="flex space-x-4">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <form action="{{ route('posts.store') }}" method="POST">
                    @csrf
                    <textarea name="content" 
                              placeholder="What's happening!" 
                              class="w-full text-xl bg-transparent outline-none resize-none"
                              rows="4"
                              maxlength="280"></textarea>
                    @error('content')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                    <div class="flex justify-end pt-4 border-t border-gray-200">
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-600 transition">
                            Post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Posts Feed -->
    <div>
        @forelse($posts as $post)
            <div class="border-b border-gray-200 p-4 hover:bg-gray-50 transition cursor-pointer group">
                <div class="flex space-x-3">
                    <!-- Avatar -->
                    <a href="{{ route('profile.show', $post->user) }}" class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold hover:opacity-80 transition">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </div>
                    </a>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <!-- Header -->
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('profile.show', $post->user) }}" class="font-bold hover:underline">{{ $post->user->name }}</a>
                            <span class="text-gray-500">@{{ strtolower(str_replace(' ', '', $post->user->name)) }}</span>
                            <span class="text-gray-500">·</span>
                            <span class="text-gray-500 text-sm">{{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Post Content -->
                        <a href="{{ route('posts.show', $post) }}" class="block">
                            <p class="text-base text-gray-900 mt-2 whitespace-pre-wrap break-words">{{ $post->content }}</p>
                        </a>

                        <!-- Reaction Stats -->
                        <div class="flex text-gray-500 mt-4 space-x-8 text-sm max-w-md">
                            <button type="button" class="flex items-center space-x-2 hover:text-blue-500 hover:bg-blue-50 px-2 py-1 rounded group/btn transition">
                                <div class="group-hover/btn:bg-blue-100 p-2 rounded-full transition">
                                    <i class="far fa-comment"></i>
                                </div>
                                <span class="text-xs">{{ $post->comments()->count() }}</span>
                            </button>

                            <button type="button" class="flex items-center space-x-2 hover:text-green-500 hover:bg-green-50 px-2 py-1 rounded group/btn transition">
                                <div class="group-hover/btn:bg-green-100 p-2 rounded-full transition">
                                    <i class="fas fa-retweet"></i>
                                </div>
                                <span class="text-xs">0</span>
                            </button>

                            <form action="{{ route('likes.toggle', $post) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="flex items-center space-x-2 hover:text-red-500 hover:bg-red-50 px-2 py-1 rounded group/btn transition">
                                    <div class="group-hover/btn:bg-red-100 p-2 rounded-full transition">
                                        <i class="far fa-heart like-btn {{ $post->isLikedBy(auth()->user()) ? 'liked fas text-red-500' : 'far' }}"></i>
                                    </div>
                                    <span class="text-xs {{ $post->isLikedBy(auth()->user()) ? 'text-red-500 font-bold' : '' }}">{{ $post->likes()->count() }}</span>
                                </button>
                            </form>

                            <button type="button" class="flex items-center space-x-2 hover:text-blue-500 hover:bg-blue-50 px-2 py-1 rounded group/btn transition">
                                <div class="group-hover/btn:bg-blue-100 p-2 rounded-full transition">
                                    <i class="far fa-share"></i>
                                </div>
                            </button>
                        </div>

                        <!-- Actions (only for post owner) -->
                        @if(auth()->user()->id === $post->user_id)
                            <div class="flex justify-end space-x-2 mt-2 opacity-0 group-hover:opacity-100 transition">
                                <a href="{{ route('posts.edit', $post) }}" class="text-blue-500 hover:text-blue-600 p-2 hover:bg-blue-100 rounded-full transition">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Delete this post?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600 p-2 hover:bg-red-100 rounded-full transition">
                                        <i class="fas fa-trash text-sm"></i>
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
                <p class="text-gray-500 text-xl">No posts yet. Be the first to post!</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($posts->hasPages())
        <div class="p-4 border-t border-gray-200">
            {{ $posts->links() }}
        </div>
    @endif

    <script>
        // Add animation to like button
        document.querySelectorAll('.like-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.classList.add('animate-bounce');
                setTimeout(() => this.classList.remove('animate-bounce'), 600);
            });
        });
    </script>
@endsection
