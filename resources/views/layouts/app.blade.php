<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Twitter Clone')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .like-btn { transition: all 0.2s ease; }
        .like-btn.liked { color: #e74c3c; }
        .like-btn:hover { transform: scale(1.1); }
    </style>
</head>
<body class="bg-white">
    <div class="flex h-screen bg-gray-50">
        <!-- Sidebar -->
        <aside class="w-64 border-r border-gray-200 p-4 bg-white sticky top-0 h-screen overflow-y-auto flex flex-col">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-blue-500">𝕏</h1>
            </div>

            <nav class="space-y-4 mb-8 flex-1">
                <a href="{{ route('posts.index') }}" class="flex items-center space-x-4 p-3 rounded-full hover:bg-blue-50 transition text-lg">
                    <i class="fas fa-home text-2xl"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('explore') }}" class="flex items-center space-x-4 p-3 rounded-full hover:bg-blue-50 transition text-lg">
                    <i class="fas fa-bell text-2xl"></i>
                    <span>Explore</span>
                </a>
                <a href="{{ route('bookmarks') }}" class="flex items-center space-x-4 p-3 rounded-full hover:bg-blue-50 transition text-lg">
                    <i class="fas fa-bookmark text-2xl"></i>
                    <span>Bookmarks</span>
                </a>
                <a href="{{ route('messages') }}" class="flex items-center space-x-4 p-3 rounded-full hover:bg-blue-50 transition text-lg">
                    <i class="fas fa-envelope text-2xl"></i>
                    <span>Messages</span>
                </a>
            </nav>

            <a href="{{ route('posts.create') }}" class="block w-full bg-blue-500 text-white py-3 rounded-full font-bold text-lg hover:bg-blue-600 mb-8 text-center">
                Post
            </a>

            <!-- User Profile -->
            <div class="border-t border-gray-200 pt-4 relative group">
                <a href="{{ route('profile.show', auth()->user()) }}" class="flex items-center space-x-2 p-3 rounded hover:bg-blue-50 cursor-pointer transition">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm truncate">{{ auth()->user()->name }}</p>
                        <p class="text-gray-500 text-xs">@{{ strtolower(str_replace(' ', '', auth()->user()->name)) }}</p>
                    </div>
                </a>
                <div class="hidden group-hover:block absolute bottom-20 left-4 bg-white border border-gray-300 rounded-lg shadow-lg py-2 w-56 z-50">
                    <a href="{{ route('profile.show', auth()->user()) }}" class="block px-4 py-2 hover:bg-gray-100 flex items-center space-x-2">
                        <i class="fas fa-user"></i>
                        <span>View Profile</span>
                    </a>
                    <a href="{{ route('profile.edit', auth()->user()) }}" class="block px-4 py-2 hover:bg-gray-100 flex items-center space-x-2">
                        <i class="fas fa-edit"></i>
                        <span>Edit Profile</span>
                    </a>
                    <hr class="my-2">
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 flex items-center space-x-2">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 max-w-2xl border-r border-gray-200 bg-white">
            <!-- Header -->
            <div class="sticky top-0 bg-white bg-opacity-80 backdrop-blur border-b border-gray-200 p-4 z-10">
                <h2 class="text-xl font-bold">@yield('page-title', 'Home')</h2>
            </div>

            <!-- Messages -->
            @if ($message = Session::get('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 m-4 rounded">
                    {{ $message }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 m-4 rounded">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Right Sidebar - Trends -->
        <aside class="w-72 border-l border-gray-200 p-4 bg-white hidden lg:block sticky top-0 h-screen overflow-y-auto">
            <div class="bg-gray-100 rounded-full px-4 py-3 mb-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-search text-gray-500"></i>
                    <input type="text" placeholder="Search Twitter" class="w-full bg-gray-100 outline-none text-sm">
                </div>
            </div>

            <div class="bg-gray-50 rounded-2xl p-4 sticky top-20">
                <h3 class="text-xl font-bold mb-4">What's happening</h3>
                <div class="space-y-4">
                    <div class="hover:bg-gray-100 p-3 rounded cursor-pointer transition">
                        <p class="text-gray-500 text-sm">Trending Worldwide</p>
                        <p class="font-bold text-base">#Laravel</p>
                        <p class="text-gray-500 text-sm">2.5M posts</p>
                    </div>
                    <div class="hover:bg-gray-100 p-3 rounded cursor-pointer transition">
                        <p class="text-gray-500 text-sm">Technology · Trending</p>
                        <p class="font-bold text-base">Web Development</p>
                        <p class="text-gray-500 text-sm">1.2M posts</p>
                    </div>
                    <div class="hover:bg-gray-100 p-3 rounded cursor-pointer transition">
                        <p class="text-gray-500 text-sm">Coding · Trending</p>
                        <p class="font-bold text-base">PHP</p>
                        <p class="text-gray-500 text-sm">856K posts</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</body>
</html>
