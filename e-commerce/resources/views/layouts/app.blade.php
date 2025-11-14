<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ECOCREATIONS - Productos Ecológicos')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>
<body class="bg-gray-50">
    <!-- TOP BAR -->
    <div class="bg-gray-900 text-white text-xs py-2">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <span>📞 +51 999 999 999</span>
                <span>📧 contacto@ecocreations.com</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <span>¡Hola, {{ auth()->user()->name }}!</span>
                @else
                    <a href="{{ route('login') }}" class="hover:text-green-400">Iniciar Sesión</a>
                    <span>|</span>
                    <a href="{{ route('register') }}" class="hover:text-green-400">Crear Cuenta</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- NAVBAR PRINCIPAL -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <!-- LOGO -->
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="bg-green-600 text-white p-2 rounded-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-gray-800">ECOCREATIONS</span>
                </a>

                <!-- BUSCADOR -->
                <div class="hidden md:flex flex-1 max-w-xl mx-8">
                    <form action="{{ route('products.index') }}" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   placeholder="Buscar productos ecológicos..."
                                   class="w-full border-2 border-gray-300 rounded-full px-6 py-3 pr-12 focus:border-green-500 focus:outline-none">
                            <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-green-600 text-white p-2 rounded-full hover:bg-green-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ACCIONES -->
                <div class="flex items-center gap-6">
                    @auth
                        <!-- DROPDOWN USUARIO -->
                        <div class="relative group hidden md:block">
                            <button class="flex items-center gap-2 hover:text-green-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span class="text-sm">Mi Cuenta</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                                <a href="{{ route('orders.index') }}" class="block px-4 py-3 hover:bg-gray-50 border-b">
                                    📦 Mis Pedidos
                                </a>
                                @if(auth()->user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 hover:bg-gray-50 border-b">
                                        ⚙️ Panel Admin
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-3 hover:bg-gray-50 text-red-600">
                                        🚪 Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                    <!-- CARRITO -->
                    <a href="{{ route('cart.index') }}" class="relative hover:text-green-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        @auth
                            @php
                                $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                                $cartCount = $cart ? $cart->items()->sum('quantity') : 0;
                            @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        @endauth
                        <span class="hidden md:block text-xs mt-1">Carrito</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- MENU DE CATEGORIAS -->
        <div class="border-t border-gray-200">
            <div class="container mx-auto px-4">
                <div class="flex items-center gap-8 py-3 overflow-x-auto">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-gray-700 hover:text-green-600 whitespace-nowrap">
                        🏠 Inicio
                    </a>
                    <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-700 hover:text-green-600 whitespace-nowrap">
                        🛍️ Todos los Productos
                    </a>
                    @foreach(\App\Models\Category::take(5)->get() as $cat)
                        <a href="{{ route('products.index', ['category' => $cat->id]) }}" 
                           class="text-sm font-medium text-gray-700 hover:text-green-600 whitespace-nowrap">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                    <a href="{{ route('products.index') }}" class="text-sm font-medium text-green-600 hover:text-green-700 whitespace-nowrap">
                        Ver Todas →
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ALERTAS -->
    @if(session('success'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- CONTENIDO -->
    <main class="min-h-screen py-8">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">🌱 ECOCREATIONS</h3>
                    <p class="text-sm mb-4">Productos 100% ecológicos y sostenibles para un futuro mejor.</p>
                    <div class="flex gap-3">
                        <a href="#" class="bg-gray-800 p-2 rounded-full hover:bg-green-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="bg-gray-800 p-2 rounded-full hover:bg-green-600 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Categorías</h4>
                    <ul class="space-y-2 text-sm">
                        @foreach(\App\Models\Category::take(5)->get() as $category)
                            <li><a href="{{ route('products.index', ['category' => $category->id]) }}" class="hover:text-green-400">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Mi Cuenta</h4>
                    <ul class="space-y-2 text-sm">
                        @auth
                            <li><a href="{{ route('orders.index') }}" class="hover:text-green-400">Mis Pedidos</a></li>
                            <li><a href="{{ route('cart.index') }}" class="hover:text-green-400">Carrito</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-green-400">Iniciar Sesión</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-green-400">Crear Cuenta</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Contacto</h4>
                    <ul class="space-y-2 text-sm">
                        <li>📧 contacto@ecocreations.com</li>
                        <li>📞 +51 999 999 999</li>
                        <li>📍 Lima, Perú</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; 2024 ECOCREATIONS. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>