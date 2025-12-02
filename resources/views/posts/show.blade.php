@extends('layouts.app')

@section('page-title', 'View Post')

@section('content')
    <!-- Original Post -->
    <div class="border-b border-gray-200 p-4">
        <div class="flex space-x-4">
            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                {{ strtoupper(substr($post->user->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="flex items-center space-x-2">
                    <a href="#" class="font-bold hover:underline">{{ $post->user->name }}</a>
                    <span class="text-gray-500">@{{ strtolower(str_replace(' ', '', $post->user->name)) }}</span>
                </div>
                <p class="text-2xl font-bold mt-3 whitespace-pre-wrap break-words">{{ $post->content }}</p>
                <p class="text-gray-500 mt-3">{{ $post->created_at->format('M d, Y · g:i A') }}</p>

                <!-- Stats -->
                <div class="flex space-x-6 py-4 border-t border-b border-gray-200 text-gray-500 my-4">
                    <div><span class="font-bold text-black">{{ $post->comments()->count() }}</span> Comments</div>
                    <div><span class="font-bold text-black">0</span> Retweets</div>
                    <div><span class="font-bold text-black">{{ $post->likes()->count() }}</span> Likes</div>
                </div>

                <!-- Actions -->
                <div class="flex justify-around text-gray-500 py-3 border-b border-gray-200">
                    <button class="hover:text-blue-500 hover:bg-blue-50 p-2 rounded-full flex-1"><i class="far fa-comment text-lg"></i></button>
                    <button class="hover:text-green-500 hover:bg-green-50 p-2 rounded-full flex-1"><i class="fas fa-retweet text-lg"></i></button>
                    <form action="{{ route('likes.toggle', $post) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full hover:text-red-500 hover:bg-red-50 p-2 rounded-full"><i class="far fa-heart text-lg"></i></button>
                    </form>
                    <button class="hover:text-blue-500 hover:bg-blue-50 p-2 rounded-full flex-1"><i class="far fa-share text-lg"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="p-4 border-b border-gray-200">
        <h3 class="text-xl font-bold mb-4">Comments</h3>

        <!-- Comment Form -->
        @auth
            <div class="flex space-x-4 mb-6">
                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1">
                    <form action="{{ route('comments.store', $post) }}" method="POST">
                        @csrf
                        <textarea name="content" 
                                  placeholder="Add a comment..." 
                                  class="w-full text-base bg-transparent outline-none resize-none border-b border-gray-200 pb-4"
                                  rows="3"></textarea>
                        @error('content')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                        <div class="flex justify-end pt-4">
                            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-600 transition">
                                Reply
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endauth

        <!-- Comments List -->
        @forelse($post->comments as $comment)
            <div class="border-b border-gray-200 p-4 hover:bg-gray-50 transition">
                <div class="flex space-x-3">
                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <a href="#" class="font-bold hover:underline">{{ $comment->user->name }}</a>
                            <span class="text-gray-500">@{{ strtolower(str_replace(' ', '', $comment->user->name)) }}</span>
                            <span class="text-gray-500">·</span>
                            <span class="text-gray-500 text-sm">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-900 mt-2 whitespace-pre-wrap break-words">{{ $comment->content }}</p>

                        @if(auth()->user()->id === $comment->user_id)
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline mt-2" onsubmit="return confirm('Delete this comment?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 text-sm">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 py-4">No comments yet.</p>
        @endforelse
    </div>
@endsection
