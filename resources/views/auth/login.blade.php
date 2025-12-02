@extends('auth.layout')

@section('title', 'Login')
@section('heading', 'Sign in to your account')

@section('form')
    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required autofocus>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" id="password" name="password" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div class="flex items-center">
            <input type="checkbox" id="remember" name="remember" class="rounded">
            <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
        </div>

        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-full font-bold hover:bg-blue-600 transition">
            Sign In
        </button>
    </form>
@endsection

@section('footer')
    Don't have an account? <a href="{{ route('register') }}" class="text-blue-500 font-bold hover:underline">Sign up</a>
@endsection
