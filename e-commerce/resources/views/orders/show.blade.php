@extends('layouts.app')

@section('title', 'Orden #' . $order->order_number . ' - ECOCREATIONS')

@section('content')
<div class="mb-6">
    <a href="{{ route('orders.index') }}" class="text-green-600 hover:text-green-800">
        ← Volver a Mis Órdenes
    </a>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-3xl font-bold">Orden #{{ $order->order_number }}</h1>
            <p class="text-gray-600">Realizada el {{ $order->created_at->format('d/m/Y') }} a las {{ $order->created_at->format('H:i') }}</p>
        </div>
        <div>
            <span class="px-4 py-2 rounded-full text-sm font-semibold
                @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                @elseif($order->status == 'delivered') bg-green-100 text-green-800
                @else bg-red-100 text-red-800
                @endif">
                @switch($order->status)
                    @case('pending') 🕒 Pendiente @break
                    @case('processing') ⚙️ En Proceso @break
                    @case('shipped') 🚚 Enviado @break
                    @case('delivered') ✅ Entregado @break
                    @case('cancelled') ❌ Cancelado @break
                @endswitch
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pb-6 border-b">
        <div>
            <h3 class="font-semibold mb-2">Información de Envío</h3>
            <p class="text-gray-700">{{ $order->shipping_address }}</p>
            <p class="text-gray-700">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
            <p class="text-gray-700">{{ $order->shipping_country }}</p>
        </div>
        <div>
            <h3 class="font-semibold mb-2">Detalles del Cliente</h3>
            <p class="text-gray-700">{{ $order->user->name }}</p>
            <p class="text-gray-700">{{ $order->user->email }}</p>
        </div>
    </div>

    @if($order->notes)
        <div class="mb-6 pb-6 border-b">
            <h3 class="font-semibold mb-2">Notas de la Orden</h3>
            <p class="text-gray-700">{{ $order->notes }}</p>
        </div>
    @endif

    <div class="mb-6">
        <h3 class="font-semibold mb-4">Productos</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Producto</th>
                        <th class="px-4 py-3 text-center">Cantidad</th>
                        <th class="px-4 py-3 text-right">Precio Unit.</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item->product->images->first()?->image_path ?? 'https://via.placeholder.com/60' }}" 
                                         alt="{{ $item->product->name }}"
                                         class="w-12 h-12 object-cover rounded">
                                    <span class="font-medium">{{ $item->product->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">S/ {{ number_format($item->price, 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold">S/ {{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end">
        <div class="w-full md:w-1/3 space-y-2">
            <div class="flex justify-between">
                <span>Subtotal:</span>
                <span>S/ {{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span>IGV (18%):</span>
                <span>S/ {{ number_format($order->tax, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span>Envío:</span>
                <span>S/ {{ number_format($order->shipping, 2) }}</span>
            </div>
            <div class="flex justify-between font-bold text-lg pt-2 border-t">
                <span>Total:</span>
                <span class="text-green-600">S/ {{ number_format($order->total, 2) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection