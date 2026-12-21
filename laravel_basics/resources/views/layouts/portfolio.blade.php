<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Portfolio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <nav class="bg-indigo-700 text-white p-5">
        <div class="max-w-6xl mx-auto flex justify-between">
            <h1 class="text-xl font-bold">My Portfolio CMS</h1>
            <a href="{{ route('posts.index') }}">All Posts</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        @yield('content')
    </main>
</body>
</html>
