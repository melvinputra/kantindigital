<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\StandController as SiswaStandController;
use App\Http\Controllers\Siswa\OrderController as SiswaOrderController;
use App\Http\Controllers\Siswa\WalletController as SiswaWalletController;
use App\Http\Controllers\Siswa\CartController as SiswaCartController;
use App\Http\Controllers\Siswa\ProfileController as SiswaProfileController;
use App\Http\Controllers\Siswa\NotificationController as SiswaNotificationController;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboard;
use App\Http\Controllers\Penjual\MenuController as PenjualMenuController;
use App\Http\Controllers\Penjual\OrderController as PenjualOrderController;
use App\Http\Controllers\Penjual\LaporanController as PenjualLaporanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\StandController as AdminStandController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\TopupController as AdminTopupController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $standCount = \App\Models\Stand::count();
    $menuCount = \App\Models\Menu::count();
    $orderToday = \App\Models\Order::whereDate('created_at', today())->count();
    $featuredMenus = \App\Models\Menu::where('status', 'available')
        ->where('stock', '>', 0)
        ->with('stand')
        ->latest()
        ->take(3)
        ->get();

    return view('welcome', compact('standCount', 'menuCount', 'orderToday', 'featuredMenus'));
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Login Siswa
    Route::get('/login/siswa', [AuthController::class, 'showLoginSiswa'])->name('login.siswa');
    Route::post('/login/siswa', [AuthController::class, 'loginSiswa']);

    // Login Penjual
    Route::get('/login/penjual', [AuthController::class, 'showLoginPenjual'])->name('login.penjual');
    Route::post('/login/penjual', [AuthController::class, 'loginPenjual']);

    // Login Admin
    Route::get('/login/admin', [AuthController::class, 'showLoginAdmin'])->name('login.admin');
    Route::post('/login/admin', [AuthController::class, 'loginAdmin']);

    // Default login redirect (required by auth middleware)
    Route::get('/login', function () {
        return view('auth.login-choose');
    })->name('login');

    // Register (Siswa only)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot / Reset Password
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetToken'])->name('password.email');
    Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Siswa Routes
|--------------------------------------------------------------------------
*/
Route::prefix('siswa')->middleware(['auth', 'role:siswa'])->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');

    // Stands & Menu
    Route::get('/stands', [SiswaStandController::class, 'index'])->name('stands.index');
    Route::get('/stands/{stand}', [SiswaStandController::class, 'show'])->name('stands.show');

    // Orders
    Route::get('/orders', [SiswaOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create/{stand}', [SiswaOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [SiswaOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [SiswaOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/cancel', [SiswaOrderController::class, 'cancel'])->name('orders.cancel');

    // Wallet
    Route::get('/wallet', [SiswaWalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/topup', [SiswaWalletController::class, 'topup'])->name('wallet.topup');

    // Cart
    Route::get('/cart', [SiswaCartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [SiswaCartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [SiswaCartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [SiswaCartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [SiswaCartController::class, 'clear'])->name('cart.clear');
    Route::get('/cart/count', [SiswaCartController::class, 'count'])->name('cart.count');
    Route::post('/cart/checkout', [SiswaCartController::class, 'checkout'])->name('cart.checkout');

    // Profile
    Route::get('/profile', [SiswaProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [SiswaProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [SiswaProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifications
    Route::get('/notifications', [SiswaNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [SiswaNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [SiswaNotificationController::class, 'markAllRead'])->name('notifications.readAll');
});

/*
|--------------------------------------------------------------------------
| Penjual Routes
|--------------------------------------------------------------------------
*/
Route::prefix('penjual')->middleware(['auth', 'role:penjual'])->name('penjual.')->group(function () {
    Route::get('/dashboard', [PenjualDashboard::class, 'index'])->name('dashboard');

    // Menu CRUD
    Route::resource('menus', PenjualMenuController::class)->except(['show']);

    // Orders
    Route::get('/orders', [PenjualOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [PenjualOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [PenjualOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::patch('/orders/{order}/confirm-payment', [PenjualOrderController::class, 'confirmPayment'])->name('orders.confirmPayment');
    Route::patch('/orders/{order}/reject', [PenjualOrderController::class, 'reject'])->name('orders.reject');

    // Laporan
    Route::get('/laporan', [PenjualLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf', [PenjualLaporanController::class, 'exportPdf'])->name('laporan.exportPdf');
    Route::get('/laporan/export-excel', [PenjualLaporanController::class, 'exportExcel'])->name('laporan.exportExcel');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Stand Management
    Route::resource('stands', AdminStandController::class);

    // User Management
    Route::resource('users', AdminUserController::class);

    // Global Reports
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');

    // Top Up Approval
    Route::get('/topups', [AdminTopupController::class, 'index'])->name('topups.index');
    Route::post('/topups/{transaction}/approve', [AdminTopupController::class, 'approve'])->name('topups.approve');
    Route::post('/topups/{transaction}/reject', [AdminTopupController::class, 'reject'])->name('topups.reject');
});
