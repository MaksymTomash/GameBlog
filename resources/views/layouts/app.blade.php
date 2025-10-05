<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Блог VideoGames')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">
                    <a href="{{ route('home') }}" class="hover:text-blue-600">
                        Блог VideoGames
                    </a>
                </h1>
                
                <div class="flex items-center space-x-6">
                    <nav class="hidden md:flex space-x-6">
                        <a href="{{ route('home') }}" 
                           class="text-gray-600 hover:text-blue-600 {{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : '' }}">
                            Головна
                        </a>
                        <a href="{{ route('posts.index') }}" 
                           class="text-gray-600 hover:text-blue-600 {{ request()->routeIs('posts.*') ? 'text-blue-600 font-semibold' : '' }}">
                            Пости
                        </a>
                        <a href="{{ route('categories.index') }}" 
                           class="text-gray-600 hover:text-blue-600 {{ request()->routeIs('categories.*') ? 'text-blue-600 font-semibold' : '' }}">
                            Категорії
                        </a>
                        <a href="{{ route('tags.index') }}" 
                           class="text-gray-600 hover:text-blue-600 {{ request()->routeIs('tags.*') ? 'text-blue-600 font-semibold' : '' }}">
                            Теги
                        </a>
                    </nav>
                    
                    <!-- Auth Links -->
                    <div class="hidden md:flex items-center space-x-4">
                        @auth
                            <a href="{{ route('profile.show') }}" 
                               class="text-gray-600 hover:text-blue-600 transition">
                                {{ Auth::user()->name }}
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="text-gray-600 hover:text-red-600 transition">
                                    Вихід
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" 
                               class="text-gray-600 hover:text-blue-600 transition">
                                Вхід
                            </a>
                            <a href="{{ route('register') }}" 
                               class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                                Реєстрація
                            </a>
                        @endauth
                    </div>
                </div>
                
                <!-- Mobile menu button -->
                <button class="md:hidden text-gray-600 hover:text-gray-800" id="mobile-menu-button">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile menu -->
            <nav class="md:hidden mt-4 space-y-2 hidden" id="mobile-menu">
                <a href="{{ route('home') }}" 
                   class="block text-gray-600 hover:text-blue-600 py-2 {{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : '' }}">
                    Головна
                </a>
                <a href="{{ route('posts.index') }}" 
                   class="block text-gray-600 hover:text-blue-600 py-2 {{ request()->routeIs('posts.*') ? 'text-blue-600 font-semibold' : '' }}">
                    Пости
                </a>
                <a href="{{ route('categories.index') }}" 
                   class="block text-gray-600 hover:text-blue-600 py-2 {{ request()->routeIs('categories.*') ? 'text-blue-600 font-semibold' : '' }}">
                    Категорії
                </a>
                <a href="{{ route('tags.index') }}" 
                   class="block text-gray-600 hover:text-blue-600 py-2 {{ request()->routeIs('tags.*') ? 'text-blue-600 font-semibold' : '' }}">
                    Теги
                </a>
                
                <!-- Mobile Auth Links -->
                <div class="border-t border-gray-200 pt-2 mt-2">
                    @auth
                        <a href="{{ route('profile.show') }}" 
                           class="block text-gray-600 hover:text-blue-600 py-2">
                            Мій профіль ({{ Auth::user()->name }})
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="block w-full text-left text-gray-600 hover:text-red-600 py-2">
                                Вихід
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" 
                           class="block text-gray-600 hover:text-blue-600 py-2">
                            Вхід
                        </a>
                        <a href="{{ route('register') }}" 
                           class="block text-blue-500 hover:text-blue-700 py-2 font-medium">
                            Реєстрація
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <!-- Main content -->
    <main class="container mx-auto px-4 py-8 flex-grow">
        @include('partials.flash')
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="container mx-auto px-4 py-6 text-center">
            <p>&copy; {{ date('Y') }} VideoGames Blog. Всі права захищені.</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>