<?php
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Middleware\EnsureActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/daftar', [RegisterController::class, 'show'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware(['auth', EnsureActive::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/barang', [ItemController::class, 'index'])->name('items.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');

    Route::get('/transaksi', [TransactionController::class, 'index'])
        ->middleware(RoleMiddleware::class . ':ppic,produksi')->name('transactions.index');

    Route::middleware(RoleMiddleware::class . ':ppic')->group(function () {
        Route::get('/barang/tambah', [ItemController::class, 'create'])->name('items.create');
        Route::post('/barang', [ItemController::class, 'store'])->name('items.store');
        Route::get('/barang/{item}/ubah', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/barang/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/barang/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

        Route::post('/transaksi/masuk', [TransactionController::class, 'storeIn'])->name('transactions.in');

        Route::get('/persetujuan', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/persetujuan/{itemRequest}', [ApprovalController::class, 'show'])->name('approvals.show');
        Route::post('/persetujuan/{itemRequest}/setujui', [ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('/persetujuan/{itemRequest}/tolak', [ApprovalController::class, 'reject'])->name('approvals.reject');
    });

    Route::post('/transaksi/permintaan', [TransactionController::class, 'storeRequest'])
        ->middleware(RoleMiddleware::class . ':produksi')->name('transactions.request');

    Route::middleware(RoleMiddleware::class . ':admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', AdminDashboard::class)->name('dashboard');

        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/tambah', [UserController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{user}/ubah', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/pengguna/{user}/status', [UserController::class, 'toggle'])->name('users.status');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::post('/pendaftaran/{user}/setujui', [RegistrationController::class, 'approve'])->name('registrations.approve');
        Route::delete('/pendaftaran/{user}', [RegistrationController::class, 'reject'])->name('registrations.reject');

        Route::get('/log', LogController::class)->name('logs.index');
    });
});
