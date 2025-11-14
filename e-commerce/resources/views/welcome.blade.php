@extends('layouts.app')

@section('title', 'ECOCREATIONS - Productos Ecológicos')

@section('content')
<div class="container mx-auto px-4">
    
    <!-- HERO BANNER -->
    <div class="relative bg-gradient-to-r from-primary-600 via-primary-500 to-secondary-500 rounded-3xl overflow-hidden mb-12 shadow-2xl">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative z-10 py-20 px-8 md:px-16">
            <div class="max-w-3xl">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    Vive Verde, <br>Compra Sostenible 🌱
                </h1>
                <p class="text-xl text-white/90 mb-8">
                    Descubre productos 100% ecológicos que cuidan de ti y del planeta. 
                    Envío gratis en compras mayores a S/ 100.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" 
                       class="bg-white text-primary-600 px-8 py-4 rounded-full font-bold text-lg shadow-lg hover:bg-gray-50 transform hover:scale-105 transition">
                        🛍️ Ver Productos
                    </a>
                    <a href="{{ route('products.index', ['category' => 1]) }}" 
                       class="bg-primary-700 text-white px-8 py-4 rounded-full font-bold text-lg shadow-lg hover:bg-primary-800 transform hover:scale-105 transition">
                        🌿 Ofertas del Mes
                    </a>
                </div>
            </div>
        </div>
        <!-- Decoracion -->
        <div class="absolute bottom-0 right-0 opacity-20">
            <svg class="w-64 h-64" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path fill="#ffffff" d="M44.7,-76.4C58.8,-69.2,71.8,-59.1,79.6,-45.8C87.4,-32.6,90,-16.3,88.5,-0.9C87,14.6,81.4,29.2,73.1,42.3C64.8,55.4,53.8,67,40.6,74.3C27.4,81.6,12,84.6,-3.4,90.7C-18.8,96.8,-34.2,106,-48.1,103.8C-62,101.6,-74.4,88,-81.1,72.1C-87.8,56.2,-88.8,38,-86.9,21.3C-85,4.6,-80.2,-10.6,-73.2,-24.3C-66.2,-38,-57,-50.2,-45.8,-58.8C-34.6,-67.4,-21.4,-72.4,-7.2,-72.9C7,-73.4,30.6,-83.6,44.7,-76.4Z" transform="translate(100 100)" />
            </svg>
        </div>
    </div>

    <!-- CATEGORIAS -->
    <div class="mb-16">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-bold text-gray-900 mb-3">Explora por Categorías</h2>
            <p class="text-gray-600">Encuentra lo que necesitas de forma rápida</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @php
                $categoryIcons = ['🏠', '👕', '💅', '🥗', '🌳', '💡'];
                $categoryColors = [
                    'from-blue-400 to-blue-600',
                    'from-pink-400 to-pink-600',
                    'from-purple-400 to-purple-600',
                    'from-green-400 to-green-600',
                    'from-emerald-400 to-emerald-600',
                    'from-yellow-400 to-yellow-600',
                ];
            @endphp
            
            @foreach($categories as $index => $category)
                <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                   class="group bg-gradient-to-br {{ $categoryColors[$index % 6] }} p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all transform hover:-translate-y-2">
                    <div class="text-center">
                        <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">
                            {{ $categoryIcons[$index % 6] }}
                        </div>
                        <h3 class="font-bold text-white text-sm mb-1">
                            {{ $category->name }}
                        </h3>
                        <p class="text-xs text-white/80">{{ $category->products->count() }} items</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- BENEFICIOS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
        <div class="bg-gradient-to-br from-primary-50 to-primary-100 p-6 rounded-2xl text-center border-2 border-primary-200">
            <div class="text-4xl mb-3">🚚</div>
            <h3 class="font-bold text-gray-900 mb-2">Envío Gratis</h3>
            <p class="text-sm text-gray-600">En compras +S/ 100</p>
        </div>
        <div class="bg-gradient-to-br from-secondary-50 to-secondary-100 p-6 rounded-2xl text-center border-2 border-secondary-200">
            <div class="text-4xl mb-3">🌱</div>
            <h3 class="font-bold text-gray-900 mb-2">100% Ecológico</h3>
            <p class="text-sm text-gray-600">Certificado y sostenible</p>
        </div>
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl text-center border-2 border-purple-200">
            <div class="text-4xl mb-3">💚</div>
            <h3 class="font-bold text-gray-900 mb-2">Comercio Justo</h3>
            <p class="text-sm text-gray-600">Apoyamos productores</p>
        </div>
        <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-6 rounded-2xl text-center border-2 border-orange-200">
            <div class="text-4xl mb-3">🔒</div>
            <h3 class="font-bold text-gray-900 mb-2">Pago Seguro</h3>
            <p class="text-sm text-gray-600">Protección garantizada</p>
        </div>
    </div>

    <!-- PRODUCTOS DESTACADOS -->
    <div class="mb-16">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 mb-2">⭐ Productos Destacados</h2>
                <p class="text-gray-600">Los más vendidos de la semana</p>
            </div>
            <a href="{{ route('products.index') }}" 
               class="hidden md:flex items-center gap-2 text-primary-600 hover:text-primary-700 font-semibold">
                Ver todos
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all transform hover:-translate-y-2 overflow-hidden">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <!-- Imagen -->
                        <div class="relative overflow-hidden bg-gray-100">
                            <img src="{{ $product->images->first()?->image_path ?? 'https://via.placeholder.com/400' }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                            
                            <!-- Badges -->
                            <div class="absolute top-3 left-3 right-3 flex justify-between items-start">
                                @if($product->is_eco_friendly)
                                    <span class="bg-primary-500 text-white text-xs px-3 py-1 rounded-full font-bold shadow-lg">
                                        ✓ Eco
                                    </span>
                                @endif
                                @if($product->is_featured)
                                    <span class="bg-yellow-500 text-white text-xs px-3 py-1 rounded-full font-bold shadow-lg">
                                        ⭐ TOP
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Descuento -->
                            @if($product->discount_price)
                                <div class="absolute top-3 right-3">
                                    <span class="bg-red-500 text-white text-xs px-3 py-1 rounded-full font-bold shadow-lg">
                                        -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Info -->
                        <div class="p-5">
                            <p class="text-xs text-gray-500 mb-2">{{ $product->category->name }}</p>
                            <h3 class="text-base font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-primary-600 transition">
                                {{ $product->name }}
                            </h3>
                            
                            <div class="flex items-baseline gap-2 mb-4">
                                @if($product->discount_price)
                                    <span class="text-sm text-gray-400 line-through">
                                        S/ {{ number_format($product->price, 2) }}
                                    </span>
                                @endif
                                <span class="text-2xl font-bold text-primary-600">
                                    S/ {{ number_format($product->discount_price ?? $product->price, 2) }}
                                </span>
                            </div>
                            
                            <button class="w-full bg-primary-600 text-white py-3 rounded-xl hover:bg-primary-700 transition font-semibold shadow-md">
                                Ver Producto
                            </button>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-10">
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-10 py-4 rounded-full hover:from-primary-700 hover:to-secondary-700 transition font-bold text-lg shadow-xl transform hover:scale-105">
                Ver Todos los Productos
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- BANNER SECUNDARIO -->
    <div class="bg-gradient-to-r from-primary-600 to-secondary-600 rounded-3xl p-12 text-center text-white mb-16 shadow-2xl">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">🎉 ¡Suscríbete a nuestro Newsletter!</h2>
        <p class="text-lg mb-6 text-white/90">Recibe ofertas exclusivas y novedades sobre productos ecológicos</p>
        <form class="max-w-md mx-auto flex gap-3">
            <input type="email" 
                   placeholder="tu@email.com" 
                   class="flex-1 px-6 py-3 rounded-full text-gray-900 focus:outline-none focus:ring-4 focus:ring-white/50">
            <button type="submit" 
                    class="bg-white text-primary-600 px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition shadow-lg">
                Suscribirse
            </button>
        </form>
    </div>
</div>
@endsection