@extends('layouts.app')

@section('title', 'Productos - ECOCREATIONS')

@section('content')
<div class="container mx-auto px-4">
    <!-- BREADCRUMB -->
    <div class="text-sm text-gray-600 mb-6">
        <a href="{{ route('home') }}" class="hover:text-green-600">Inicio</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900 font-medium">Productos</span>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- SIDEBAR FILTROS -->
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                <h3 class="text-lg font-bold mb-4 text-gray-900">Filtros</h3>
                
                <!-- CATEGORIAS -->
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-3">Categorías</h4>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('products.index') }}" 
                               class="block py-2 px-3 rounded {{ !request('category') ? 'bg-green-50 text-green-600 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                Todas
                            </a>
                        </li>
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                                   class="block py-2 px-3 rounded {{ request('category') == $category->id ? 'bg-green-50 text-green-600 font-medium' : 'text-gray-700 hover:bg-gray-50' }}">
                                    {{ $category->name }}
                                    <span class="text-xs text-gray-500">({{ $category->products->count() }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- ORDENAR -->
                <div>
                    <h4 class="font-semibold text-gray-900 mb-3">Ordenar por</h4>
                    <select onchange="location = this.value;" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="{{ route('products.index', request()->except('sort')) }}">Relevancia</option>
                        <option value="{{ route('products.index', array_merge(request()->all(), ['sort' => 'price_asc'])) }}" 
                                {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                            Menor Precio
                        </option>
                        <option value="{{ route('products.index', array_merge(request()->all(), ['sort' => 'price_desc'])) }}"
                                {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                            Mayor Precio
                        </option>
                        <option value="{{ route('products.index', array_merge(request()->all(), ['sort' => 'newest'])) }}"
                                {{ request('sort') == 'newest' ? 'selected' : '' }}>
                            Más Recientes
                        </option>
                    </select>
                </div>
            </div>
        </aside>

        <!-- GRID DE PRODUCTOS -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    @if(request('category'))
                        {{ $categories->find(request('category'))->name ?? 'Productos' }}
                    @else
                        Todos los Productos
                    @endif
                </h1>
                <p class="text-sm text-gray-600">{{ $products->total() }} productos encontrados</p>
            </div>
            
            @if($products->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($products as $product)
                        <div class="bg-white rounded-lg shadow-sm hover:shadow-lg transition-all group">
                            <a href="{{ route('products.show', $product->slug) }}" class="block">
                                <!-- IMAGEN -->
                                <div class="relative overflow-hidden rounded-t-lg bg-gray-100">
                                    <img src="{{ $product->images->first()?->image_path ?? 'https://via.placeholder.com/300' }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300">
                                    @if($product->is_eco_friendly)
                                        <span class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full font-semibold">
                                            ✓ Eco
                                        </span>
                                    @endif
                                    @if($product->stock < 10 && $product->stock > 0)
                                        <span class="absolute top-2 right-2 bg-orange-500 text-white text-xs px-2 py-1 rounded-full font-semibold">
                                            ¡Últimos!
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- INFO -->
                                <div class="p-4">
                                    <p class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</p>
                                    <h3 class="text-sm font-medium text-gray-900 mb-2 line-clamp-2 group-hover:text-green-600 transition">
                                        {{ $product->name }}
                                    </h3>
                                    
                                    <div class="flex items-baseline gap-2 mb-2">
                                        <span class="text-xl font-bold text-green-600">
                                            S/ {{ number_format($product->price, 2) }}
                                        </span>
                                    </div>
                                    
                                    @if($product->stock > 0)
                                        <p class="text-xs text-green-600 mb-3">✓ Disponible</p>
                                    @else
                                        <p class="text-xs text-red-600 mb-3">✗ Agotado</p>
                                    @endif

                                    <button class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition text-sm font-medium">
                                        Ver Producto
                                    </button>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <!-- PAGINACION -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No se encontraron productos</h3>
                    <p class="text-gray-600 mb-4">Intenta con otros filtros o busca otro término</p>
                    <a href="{{ route('products.index') }}" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                        Ver Todos los Productos
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection