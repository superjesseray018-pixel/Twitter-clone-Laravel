@extends('layouts.app')

@section('page-title', 'Messages')

@section('content')
    <div class="border-b border-gray-200 p-4">
        <h2 class="text-2xl font-bold">Messages</h2>
        <p class="text-gray-500">Your conversations</p>
    </div>

    <div class="flex flex-col items-center justify-center h-64">
        <i class="fas fa-envelope text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-xl">You don't have any messages yet</p>
        <p class="text-gray-400 text-sm mt-2">Start a conversation with someone</p>
    </div>
@endsection
