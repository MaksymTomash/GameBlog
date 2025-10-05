<!DOCTYPE html>
<html lang="uk" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GameHub - Ігровий Блог')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .glow-text {
            text-shadow: 0 0 10px rgba(139, 92, 246, 0.5);
        }
        .card-game {
            background: linear-gradient(145deg, #1e293b 0%, #334155 100%);
            border: 1px solid rgba(139, 92, 246, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        .btn-game {
            background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);
            transition: all 0.3s ease;
        }
        .btn-game:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
        }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex flex-col text-gray-100">
    
    <header class="bg-slate-800/90 backdrop-blur-sm border-b border-purple-500/20 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-3xl font-bold glow-text">
                    <a href="{{ route('home') }}" class="hover:text-purple-400 transition-colors flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                            G
                        </div>
                        GameHub
                    </a>
                </h1>
                
                <div class="flex items-center space-x-6">
                    <nav class="hidden md:flex space-x-6">
                        <a href="{{ route('home') }}" 
                           class="flex items-center gap-2 text-gray-300 hover:text-purple-400 transition-colors {{ request()->routeIs('home') ? 'text-purple-400 font-semibold' : '' }}">
                            Головна
                        </a>
                        <a href="{{ route('posts.index') }}" 
                           class="flex items-center gap-2 text-gray-300 hover:text-purple-400 transition-colors {{ request()->routeIs('posts.*') ? 'text-purple-400 font-semibold' : '' }}">
                            Пости
                        </a>
                        <a href="{{ route('categories.index') }}" 
                           class="flex items-center gap-2 text-gray-300 hover:text-purple-400 transition-colors {{ request()->routeIs('categories.*') ? 'text-purple-400 font-semibold' : '' }}">
                            Категорії
                        </a>
                        <a href="{{ route('tags.index') }}" 
                           class="flex items-center gap-2 text-gray-300 hover:text-purple-400 transition-colors {{ request()->routeIs('tags.*') ? 'text-purple-400 font-semibold' : '' }}">
                            Теги
                        </a>
                    </nav>
                    
                    
                    <div class="hidden md:flex items-center space-x-4">
                        @auth
                            <a href="{{ route('profile.show') }}" 
                               class="flex items-center gap-2 px-4 py-2 bg-slate-700/50 rounded-lg text-gray-300 hover:text-purple-400 transition-all hover:bg-slate-700">
                                {{ Auth::user()->name }}
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center gap-2 px-4 py-2 bg-red-500/20 text-red-400 hover:bg-red-500/30 rounded-lg transition-all">
                                    Вихід
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" 
                               class="flex items-center gap-2 px-4 py-2 btn-game text-white rounded-lg font-medium">
                                Увійти
                            </a>
                            <a href="{{ route('register') }}" 
                               class="flex items-center gap-2 px-4 py-2 bg-slate-700/50 text-gray-300 hover:text-purple-400 hover:bg-slate-700 rounded-lg transition-all">
                                Реєстрація
                            </a>
                        @endauth
                    </div>
                </div>
                
                
                <button class="md:hidden text-gray-300 hover:text-purple-400" id="mobile-menu-button">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            
            
            <nav class="md:hidden mt-4 space-y-2 hidden" id="mobile-menu">
                <a href="{{ route('home') }}" 
                   class="flex items-center gap-2 text-gray-300 hover:text-purple-400 py-2 {{ request()->routeIs('home') ? 'text-purple-400 font-semibold' : '' }}">
                    Головна
                </a>
                <a href="{{ route('posts.index') }}" 
                   class="flex items-center gap-2 text-gray-300 hover:text-purple-400 py-2 {{ request()->routeIs('posts.*') ? 'text-purple-400 font-semibold' : '' }}">
                    Пости
                </a>
                <a href="{{ route('categories.index') }}" 
                   class="flex items-center gap-2 text-gray-300 hover:text-purple-400 py-2 {{ request()->routeIs('categories.*') ? 'text-purple-400 font-semibold' : '' }}">
                    Категорії
                </a>
                <a href="{{ route('tags.index') }}" 
                   class="flex items-center gap-2 text-gray-300 hover:text-purple-400 py-2 {{ request()->routeIs('tags.*') ? 'text-purple-400 font-semibold' : '' }}">
                    Теги
                </a>
                
                
                <div class="border-t border-purple-500/20 pt-2 mt-2">
                    @auth
                        <a href="{{ route('profile.show') }}" 
                           class="flex items-center gap-2 text-gray-300 hover:text-purple-400 py-2">
                            {{ Auth::user()->name }}
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="flex items-center gap-2 w-full text-left text-red-400 hover:text-red-300 py-2">
                                Вихід
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" 
                           class="flex items-center gap-2 text-gray-300 hover:text-purple-400 py-2">
                            Увійти
                        </a>
                        <a href="{{ route('register') }}" 
                           class="flex items-center gap-2 text-purple-400 hover:text-purple-300 py-2 font-medium">
                            Реєстрація
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    
    <main class="container mx-auto px-4 py-8 flex-grow">
        @include('partials.flash')
        @yield('content')
    </main>

    
    <footer class="bg-slate-800/90 border-t border-purple-500/20">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <div class="flex justify-center items-center gap-3 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                        G
                    </div>
                    <span class="text-xl font-bold glow-text">GameHub</span>
                </div>
                <p class="text-gray-400">&copy; {{ date('Y') }} GameHub - Ігровий Блог. Місце де народжуються легенди.</p>
                <div class="flex justify-center gap-6 mt-4 text-sm text-purple-300">
                    <span>Останні ігрові новини</span>
                    <span>Огляди та рецензії</span> 
                    <span>Гайди та поради</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>