<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KatalogController;

use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ReportController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk/{slug}', [HomeController::class, 'show'])->name('product.show');
Route::get('/kategori', [KatalogController::class, 'categories'])->name('kategori.index');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/tentang-kami', function () {
    return view('tentang');
})->name('about');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (strtolower(auth()->user()->role) === 'admin') {
            return redirect('/admin');
        }
        return redirect('/');
    })->name('dashboard');

    Route::get('/pesanan-saya', function () {
        $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->get();
        return view('dashboard', compact('orders'));
    })->name('pesanan.saya');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah/{id}', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/keranjang/hapus/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pembayaran/{order}', [PaymentController::class, 'show'])->name('payment.show');
    Route::put('/pembayaran/{order}', [PaymentController::class, 'update'])->name('payment.update');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
    Route::post('/chat/escalate', [\App\Http\Controllers\ChatController::class, 'escalate'])->name('chat.escalate');

    Route::get('/pesanan/{order}/ulasan', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/pesanan/{order}/ulasan/{product}', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil/edit', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profil/ubah-password', [ProfileController::class, 'passwordEdit'])->name('profile.password.edit');
    Route::put('/profil/ubah-password', [ProfileController::class, 'passwordUpdate'])->name('profile.password.update');
    Route::get('/profile/membership', [ProfileController::class, 'membership'])->name('profile.membership');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [AdminChatController::class, 'store'])->name('chat.store');

    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}', [AdminReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/export', [ReportController::class, 'exportExcel'])->name('reports.export');
});

// require __DIR__.'/auth.php';