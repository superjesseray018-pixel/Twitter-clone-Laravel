<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Twitter Clone')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
    <div class="flex h-screen">
        <!-- Left Side - Branding -->
        <div class="w-1/2 bg-blue-500 flex items-center justify-center hidden lg:flex">
            <div class="text-white text-center">
                <h1 class="text-7xl font-bold mb-4">𝕏</h1>
                <p class="text-2xl">Join the conversation</p>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="max-w-sm w-full">
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-bold text-blue-500 mb-2">𝕏</h1>
                    <h2 class="text-2xl font-bold">@yield('heading')</h2>
                </div>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @yield('form')

                <p class="text-center text-gray-600 mt-4">
                    @yield('footer')
                </p>
            </div>
        </div>
    </div>
</body>
</html>
