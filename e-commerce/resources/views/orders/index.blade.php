@extends('layouts.app')

@section('title', 'Mis Órdenes - ECOCREATIONS')

@section('content')
<h1 class="text-3xl font-bold mb-6">📦 Mis Órdenes</h1>

@if($orders->count() > 0)
    <div class="space-y-4">
        @foreach($orders as $order)
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-semibold">Orden #{{ $order->order_number }}</h3>
                        <p class="text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                            @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                            @elseif($order->status == 'delivered') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            @switch($order->status)
                                @case('pending') Pendiente @break
                                @case('processing') En Proceso @break
                                @case('shipped') Enviado @break
                                @case('delivered') Entregado @break
                                @case('cancelled') Cancelado @break
                            @endswitch
                        </span>
                    </div>
                </div>

                <div class="border-t pt-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Dirección de Envío:</p>
                            <p class="font-medium">{{ $order->shipping_address }}</p>
                            <p class="text-sm">{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
                            <p class="text-sm">{{ $order->shipping_country }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Total:</p>
                            <p class="text-2xl font-bold text-green-600">S/ {{ number_format($order->total, 2) }}</p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm font-semibold mb-2">Productos:</p>
                        <div class="space-y-2">
                            @foreach($order->items as $item)
                                <div class="flex justify-between text-sm">
                                    <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                                    <span>S/ {{ number_format($item->subtotal, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('orders.show', $order) }}" 
                       class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Ver Detalles
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <div class="text-6xl mb-4">📦</div>
        <p class="text-xl text-gray-600 mb-4">No tienes órdenes aún</p>
        <a href="{{ route('products.index') }}" class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
            Comenzar a Comprar
        </a>
    </div>
@endif
@endsection