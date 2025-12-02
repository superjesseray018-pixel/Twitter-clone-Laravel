@extends('layouts.app')

@section('page-title', 'Bookmarks')

@section('content')
    <div class="border-b border-gray-200 p-4">
        <h2 class="text-2xl font-bold">Bookmarks</h2>
        <p class="text-gray-500">Your saved posts</p>
    </div>

    <div class="flex flex-col items-center justify-center h-64">
        <i class="fas fa-bookmark text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-xl">You haven't bookmarked any posts yet</p>
        <p class="text-gray-400 text-sm mt-2">Save posts to read them later</p>
    </div>
@endsection
