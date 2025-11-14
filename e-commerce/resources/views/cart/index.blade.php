@extends('layouts.app')

@section('title', 'Carrito de Compras - ECOCREATIONS')

@section('content')
<h1 class="text-3xl font-bold mb-6">🛒 Tu Carrito de Compras</h1>

@if($cart && $cart->items->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            @foreach($cart->items as $item)
                <div class="bg-white rounded-lg shadow-md p-4 mb-4 flex gap-4">
                    <img src="{{ $item->product->images->first()?->image_path ?? 'https://via.placeholder.com/100' }}" 
                         alt="{{ $item->product->name }}" 
                         class="w-24 h-24 object-cover rounded">
                    
                    <div class="flex-1">
                        <h3 class="font-semibold text-lg">{{ $item->product->name }}</h3>
                        <p class="text-gray-600">{{ $item->product->category->name }}</p>
                        <p class="text-green-600 font-bold mt-1">S/ {{ number_format($item->product->price, 2) }}</p>
                        
                        <form action="{{ route('cart.update', $item) }}" method="POST" class="mt-2">
                            @csrf
                            @method('PATCH')
                            <div class="flex items-center gap-2">
                                <label class="text-sm">Cantidad:</label>
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                       class="border rounded px-2 py-1 w-16" onchange="this.form.submit()">
                            </div>
                        </form>
                    </div>
                    
                    <div class="text-right">
                        <p class="font-bold text-lg mb-4">S/ {{ number_format($item->product->price * $item->quantity, 2) }}</p>
                        <form action="{{ route('cart.remove', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                🗑️ Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h2 class="text-xl font-bold mb-4">Resumen del Pedido</h2>
                
                @php
                    $subtotal = $cart->getTotal();
                    $tax = $subtotal * 0.18;
                    $shipping = 15.00;
                    $total = $subtotal + $tax + $shipping;
                @endphp
                
                <div class="space-y-2 mb-4 text-sm">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span>S/ {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>IGV (18%):</span>
                        <span>S/ {{ number_format($tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Envío:</span>
                        <span>S/ {{ number_format($shipping, 2) }}</span>
                    </div>
                    <div class="border-t pt-2 flex justify-between font-bold text-lg">
                        <span>Total:</span>
                        <span class="text-green-600">S/ {{ number_format($total, 2) }}</span>
                    </div>
                </div>
                
                @auth
                    <a href="{{ route('checkout.index') }}" 
                       class="block bg-green-600 text-white text-center px-6 py-3 rounded-lg hover:bg-green-700 font-semibold">
                        Proceder al Pago
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="block bg-green-600 text-white text-center px-6 py-3 rounded-lg hover:bg-green-700 font-semibold">
                        Iniciar Sesión para Continuar
                    </a>
                @endauth
                
                <a href="{{ route('products.index') }}" 
                   class="block text-center text-green-600 hover:text-green-800 mt-4">
                    ← Seguir Comprando
                </a>
            </div>
        </div>
    </div>
@else
    <div class="text-center py-12 bg-white rounded-lg shadow">
        <div class="text-6xl mb-4">🛒</div>
        <p class="text-xl text-gray-600 mb-4">Tu carrito está vacío</p>
        <a href="{{ route('products.index') }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
            Explorar Productos
        </a>
    </div>
@endif
@endsection