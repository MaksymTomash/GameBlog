<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Блог')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen font-sans">

<header class="bg-white shadow p-4 mb-6">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-2xl font-bold">
            <a href="{{ route('home') }}">Блог VideoGames</a>
        </h1>
        <nav>
            <a href="{{ route('home') }}" class="mr-4 hover:underline">Головна</a>
            <a href="{{ route('posts.create') }}" class="hover:underline">Новий пост</a>
        </nav>
    </div>
</header>

<main class="container mx-auto px-4">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="mt-12 p-4 text-center text-gray-500">
    &copy; {{ date('Y') }} VideoGames Blog
</footer>

</body>
</html>
