<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\ReportController;

// Models
use App\Models\Product;
use App\Models\Order;
use App\Models\Contact;

// =========================================================
// 🏠 RUTE UTAMA (PUBLIC & AUTH)
// =========================================================

Route::get('/', fn() => view('welcome'));

// Logout (dilindungi middleware 'auth')
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// =========================================================
// 👤 RUTE UNTUK USER (DILINDUNGI AUTH & VERIFIED)
// =========================================================

Route::middleware(['auth', 'verified'])->group(function () {

    // Redirect ke dashboard user
    Route::get('/home', fn() => redirect('/user/dashboard'))->name('home');

    // Dashboard User
    Route::get('/user/dashboard', [ProductController::class, 'showForUser'])
        ->name('user.dashboard');

    // Menu Produk
    Route::get('/menu', [ProductController::class, 'showMenu'])
        ->name('user.menuUser');

    // Halaman Tentang
    Route::get('/about', fn() => view('user.aboutUser'))
        ->name('user.aboutUser');

    // Halaman Keranjang
    Route::get('/cart', [OrderController::class, 'cart'])
        ->name('user.cartUser');

    // Tambah item ke keranjang
    Route::post('/cart', [OrderController::class, 'addToCart'])
        ->name('cart.add');

    // Update jumlah item dalam keranjang
    Route::patch('/cart/update', [OrderController::class, 'updateCart'])
        ->name('cart.update');

    // Hapus item dari keranjang
    Route::delete('/cart/remove', [OrderController::class, 'removeCart'])
        ->name('cart.remove');

    // Checkout (buat order baru)
    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    // Halaman & proses kontak
    Route::get('/contact', [ContactController::class, 'index'])
        ->name('user.contactUser');
    Route::post('/contact', [ContactController::class, 'store'])
        ->name('contact.store');

    // Pesan Produk (opsional)
    Route::post('/products/{product}/order', [OrderController::class, 'store'])
        ->name('products.order');

    // Riwayat Pesanan
    Route::get('/orders/history', [OrderController::class, 'history'])
        ->name('orders.history');

    // Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


// =========================================================
// 🛠️ RUTE UNTUK ADMIN (DILINDUNGI AUTH & ADMIN MIDDLEWARE)
// =========================================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // -------------------------------
        // Dashboard Admin
        // -------------------------------
        Route::get('/dashboard', function () {
            // Statistik utama
            $totalProducts = Product::count();
            $pendingOrders = Order::where('status', 'Pending')->count();
            $unreadContactMessages = Contact::where('is_read', false)->count();

            // Total penjualan bulan ini
            $startOfMonth = now()->startOfMonth();
            $endOfMonth   = now()->endOfMonth();

            $monthlySales = Order::where('status', 'Completed')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->sum('total_price');

            return view('dashboard-admin', [
                'totalProducts'         => $totalProducts,
                'pendingOrders'         => $pendingOrders,
                'unreadContactMessages' => $unreadContactMessages,
                'totalSalesMonth'       => $monthlySales, // gunakan nama konsisten dengan view
            ]);
        })->name('dashboard');

        // -------------------------------
        // Laporan Penjualan
        // -------------------------------
        Route::get('/reports/sales', [ReportController::class, 'index'])
            ->name('reports.sales');
        
        // Rute BARU untuk Export Excel (Menunjuk ke ReportController@exportOrders)
        Route::get('/reports/sales/export', [ReportController::class, 'exportOrders'])
            ->name('reports.sales.export');

        // -------------------------------
        // CRUD Produk
        // -------------------------------
        Route::resource('products', ProductController::class);

        // -------------------------------
        // Kelola Pesanan
        // -------------------------------
        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');
        Route::patch('/orders/update-status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])
            ->name('orders.destroy');

        // -------------------------------
        // Kelola Pesan Kontak
        // -------------------------------
        Route::resource('contacts', AdminContactController::class)
            ->only(['index', 'destroy']);
    });

// =========================================================
// 🔒 AUTH ROUTES DEFAULT
// =========================================================

require __DIR__ . '/auth.php';