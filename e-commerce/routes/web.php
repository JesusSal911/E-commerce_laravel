<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    $featuredProducts = \App\Models\Product::featured()->active()->limit(8)->get();
    $categories = \App\Models\Category::all();
    return view('welcome', compact('featuredProducts', 'categories'));
})->name('home');

// Productos
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{slug}', [ProductController::class, 'show'])->name('products.show');

// Carrito de compras
Route::prefix('carrito')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/agregar/{product}', [CartController::class, 'add'])->name('add');
    Route::patch('/actualizar/{cartItem}', [CartController::class, 'update'])->name('update');
    Route::delete('/eliminar/{cartItem}', [CartController::class, 'remove'])->name('remove');
});

// Checkout (requiere autenticación)
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/procesar', [CheckoutController::class, 'process'])->name('checkout.process');
    
    // Órdenes del usuario
    Route::get('/mis-ordenes', function () {
        $orders = \App\Models\Order::where('user_id', auth()->id())
            ->with('items.product')
            ->latest()
            ->paginate(10);
        return view('orders.index', compact('orders'));
    })->name('orders.index');
    
    Route::get('/orden/{order}', function (\App\Models\Order $order) {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        return view('orders.show', compact('order'));
    })->name('orders.show');
});

// Panel de Administración
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/', function () {
        $totalOrders = \App\Models\Order::count();
        $totalRevenue = \App\Models\Order::sum('total');
        $totalProducts = \App\Models\Product::count();
        $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
        
        return view('admin.dashboard', compact('totalOrders', 'totalRevenue', 'totalProducts', 'pendingOrders'));
    })->name('dashboard');
    
    Route::resource('products', AdminProductController::class);
    
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

require __DIR__.'/auth.php';