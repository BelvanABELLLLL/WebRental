<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Barang;
use App\Models\Cart;
use App\Models\Peminjaman;
use App\Models\User;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\User\BarangController as UserBarangController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\PeminjamanController as UserPeminjamanController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'jumlahRental' => Barang::count(),
        'jumlahKeranjang' => Cart::where('user_id', Auth::id())->count(),
        'jumlahPeminjaman' => Peminjaman::where('user_id', Auth::id())->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/barang', [UserBarangController::class, 'index'])->name('barang.list');
    Route::post('/cart/{barang}', [CartController::class, 'store'])->name('cart.store');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/{cart}/bayar', [CartController::class, 'payment'])->name('cart.payment');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/cart/{cart}/peminjaman', [UserPeminjamanController::class, 'storeFromCart'])->name('cart.peminjaman');
    Route::post('/peminjaman/{peminjaman}/cancel', [UserPeminjamanController::class, 'cancel'])->name('peminjaman.cancel');
    Route::delete('/peminjaman/{peminjaman}', [UserPeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    Route::post('/peminjaman', [UserPeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman', [UserPeminjamanController::class, 'index'])->name('peminjaman.index');

});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'jumlahBarang' => Barang::count(),
            'jumlahUser' => User::count(),
        ]);
    })->name('dashboard');

    Route::get('/admin-test', function () {
        return "Halo Admin";
    });

    Route::resource('barang', BarangController::class);
    Route::get('/peminjaman', [AdminPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/{peminjaman}/confirm', [AdminPeminjamanController::class, 'confirm'])->name('peminjaman.confirm');
    Route::post('/peminjaman/{peminjaman}/reject', [AdminPeminjamanController::class, 'reject'])->name('peminjaman.reject');

});

require __DIR__.'/auth.php';