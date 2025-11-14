@extends('layouts.app')

@section('title', 'Checkout - ECOCREATIONS')

@section('content')
<h1 class="text-3xl font-bold mb-6">Finalizar Compra</h1>

<form action="{{ route('checkout.process') }}" method="POST">
    @csrf
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Información de Envío</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Dirección *</label>
                        <input type="text" name="shipping_address" required
                               class="w-full border rounded px-3 py-2 @error('shipping_address') border-red-500 @enderror"
                               value="{{ old('shipping_address') }}"
                               placeholder="Ej: Av. Principal 123, Dpto 301">
                        @error('shipping_address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Ciudad *</label>
                            <input type="text" name="shipping_city" required
                                   class="w-full border rounded px-3 py-2 @error('shipping_city') border-red-500 @enderror"
                                   value="{{ old('shipping_city') }}"
                                   placeholder="Lima">
                            @error('shipping_city')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Código Postal *</label>
                            <input type="text" name="shipping_postal_code" required
                                   class="w-full border rounded px-3 py-2 @error('shipping_postal_code') border-red-500 @enderror"
                                   value="{{ old('shipping_postal_code') }}"
                                   placeholder="15001">
                            @error('shipping_postal_code')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">País *</label>
                        <select name="shipping_country" required
                                class="w-full border rounded px-3 py-2 @error('shipping_country') border-red-500 @enderror">
                            <option value="">Selecciona un país</option>
                            <option value="Perú" {{ old('shipping_country') == 'Perú' ? 'selected' : '' }}>Perú</option>
                            <option value="Chile" {{ old('shipping_country') == 'Chile' ? 'selected' : '' }}>Chile</option>
                            <option value="Colombia" {{ old('shipping_country') == 'Colombia' ? 'selected' : '' }}>Colombia</option>
                            <option value="Argentina" {{ old('shipping_country') == 'Argentina' ? 'selected' : '' }}>Argentina</option>
                            <option value="México" {{ old('shipping_country') == 'México' ? 'selected' : '' }}>México</option>
                        </select>
                        @error('shipping_country')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Notas (Opcional)</label>
                        <textarea name="notes" rows="3"
                                  class="w-full border rounded px-3 py-2"
                                  placeholder="Instrucciones especiales para la entrega...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Productos en tu Orden</h2>
                
                @foreach($cart->items as $item)
                    <div class="flex gap-4 py-3 border-b last:border-b-0">
                        <img src="{{ $item->product->images->first()?->image_path ?? 'https://via.placeholder.com/80' }}" 
                             alt="{{ $item->product->name }}" 
                             class="w-16 h-16 object-cover rounded">
                        
                        <div class="flex-1">
                            <h3 class="font-semibold">{{ $item->product->name }}</h3>
                            <p class="text-sm text-gray-600">Cantidad: {{ $item->quantity }}</p>
                        </div>
                        
                        <div class="text-right">
                            <p class="font-bold">S/ {{ number_format($item->product->price * $item->quantity, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h2 class="text-xl font-bold mb-4">Resumen del Pedido</h2>
                
                @php
                    $subtotal = $cart->items->sum(function ($item) {
                        return $item->product->price * $item->quantity;
                    });
                    $tax = $subtotal * 0.18;
                    $shipping = 15.00;
                    $total = $subtotal + $tax + $shipping;
                @endphp
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal:</span>
                        <span>S/ {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>IGV (18%):</span>
                        <span>S/ {{ number_format($tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Envío:</span>
                        <span>S/ {{ number_format($shipping, 2) }}</span>
                    </div>
                    <div class="border-t pt-3 flex justify-between font-bold text-lg">
                        <span>Total a Pagar:</span>
                        <span class="text-green-600">S/ {{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold mb-3">
                    💳 Confirmar Pedido
                </button>

                <a href="{{ route('cart.index') }}" 
                   class="block text-center text-green-600 hover:text-green-800 text-sm">
                    ← Volver al Carrito
                </a>

                <div class="mt-6 pt-6 border-t">
                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                        <span>🔒</span>
                        <span>Compra 100% Segura</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <span>🚚</span>
                        <span>Envío en 2-3 días hábiles</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection