@extends('layouts.app')

@section('title', $product->name . ' - ECOCREATIONS')

@section('content')
<div class="container mx-auto px-4">
    <!-- BREADCRUMB -->
    <div class="text-sm text-gray-600 mb-6">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Inicio</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-primary-600">Productos</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="hover:text-primary-600">
            {{ $product->category->name }}
        </a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">{{ $product->name }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
        <!-- IMAGENES -->
        <div class="space-y-4">
            <div class="bg-white rounded-3xl shadow-lg overflow-hidden p-8">
                <img src="{{ $product->images->first()?->image_path ?? 'https://via.placeholder.com/600' }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-96 object-contain">
            </div>
            
            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-4">
                    @foreach($product->images->take(4) as $image)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden p-3 cursor-pointer hover:shadow-lg transition">
                            <img src="{{ $image->image_path }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-20 object-contain">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- INFORMACION -->
        <div>
            <!-- Categoría -->
            <a href="{{ route('products.index', ['category' => $product->category_id]) }}" 
               class="inline-block text-sm text-primary-600 hover:text-primary-700 font-semibold mb-3">
                {{ $product->category->name }}
            </a>
            
            <!-- Título -->
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
            
            <!-- Badges -->
            <div class="flex gap-2 mb-6">
                @if($product->is_eco_friendly)
                    <span class="bg-primary-100 text-primary-700 px-4 py-2 rounded-full text-sm font-semibold flex items-center gap-2">
                        <span>🌱</span> 100% Ecológico
                    </span>
                @endif
                @if($product->is_featured)
                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold flex items-center gap-2">
                        <span>⭐</span> Destacado
                    </span>
                @endif
            </div>

            <!-- Descripción -->
            <p class="text-gray-700 leading-relaxed mb-8 text-lg">{{ $product->description }}</p>

            <!-- Precio -->
            <div class="bg-gradient-to-br from-primary-50 to-secondary-50 rounded-2xl p-8 mb-8 border-2 border-primary-200">
                <div class="flex items-baseline gap-4 mb-3">
                    @if($product->discount_price)
                        <span class="text-2xl text-gray-400 line-through">
                            S/ {{ number_format($product->price, 2) }}
                        </span>
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                        </span>
                    @endif
                </div>
                <div class="text-5xl font-bold text-primary-600 mb-2">
                    S/ {{ number_format($product->discount_price ?? $product->price, 2) }}
                </div>
                <p class="text-sm text-gray-600">SKU: {{ $product->sku }}</p>
            </div>

            <!-- Stock -->
            <div class="mb-8">
                @if($product->stock > 0)
                    <div class="flex items-center gap-2 text-primary-600">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold">En stock ({{ $product->stock }} disponibles)</span>
                    </div>
                    @if($product->stock < 10)
                        <p class="text-sm text-orange-600 mt-2 font-medium">⚡ ¡Últimas unidades disponibles!</p>
                    @endif
                @else
                    <div class="flex items-center gap-2 text-red-600">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span class="font-semibold">Producto agotado</span>
                    </div>
                @endif
            </div>

            <!-- Form Agregar al Carrito -->
            @if($product->stock > 0)
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <div class="flex items-center gap-4 mb-6">
                        <label for="quantity" class="font-semibold text-gray-900">Cantidad:</label>
                        <div class="flex items-center border-2 border-gray-300 rounded-xl overflow-hidden">
                            <button type="button" onclick="decrementQuantity()" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 font-bold">-</button>
                            <input type="number" 
                                   name="quantity" 
                                   id="quantity" 
                                   value="1" 
                                   min="1" 
                                   max="{{ $product->stock }}" 
                                   class="w-20 text-center border-none focus:outline-none py-3 font-semibold">
                            <button type="button" onclick="incrementQuantity()" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 font-bold">+</button>
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-primary-600 to-secondary-600 text-white px-8 py-5 rounded-2xl hover:from-primary-700 hover:to-secondary-700 transition font-bold text-lg shadow-xl transform hover:scale-105 flex items-center justify-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Agregar al Carrito
                    </button>
                </form>
            @else
                <button disabled 
                        class="w-full bg-gray-400 text-white px-8 py-5 rounded-2xl font-bold text-lg cursor-not-allowed">
                    Producto No Disponible
                </button>
            @endif

            <!-- Certificaciones -->
            @if($product->eco_certifications)
                <div class="mt-8 p-6 bg-white rounded-2xl shadow-md border-2 border-primary-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span>🏅</span> Certificaciones Ecológicas
                    </h3>
                    <ul class="space-y-2">
                        @foreach(json_decode($product->eco_certifications) as $cert)
                            <li class="flex items-center gap-2 text-gray-700">
                                <svg class="w-5 h-5 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                {{ $cert }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <!-- PRODUCTOS RELACIONADOS -->
    @if($relatedProducts->count() > 0)
        <div>
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Productos Relacionados</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all transform hover:-translate-y-2">
                        <a href="{{ route('products.show', $related->slug) }}">
                            <div class="relative overflow-hidden rounded-t-2xl bg-gray-100">
                                <img src="{{ $related->images->first()?->image_path ?? 'https://via.placeholder.com/300' }}" 
                                     alt="{{ $related->name }}" 
                                     class="w-full h-48 object-cover">
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold mb-2 line-clamp-2 text-gray-900">{{ $related->name }}</h3>
                                <p class="text-xl font-bold text-primary-600">S/ {{ number_format($related->price, 2) }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    function incrementQuantity() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.max);
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    }
    
    function decrementQuantity() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }
</script>
@endsection