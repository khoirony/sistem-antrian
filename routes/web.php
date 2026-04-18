<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DropController;
use App\Livewire\WaitingRoom;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

// Halaman Landing Page
Route::view('/', 'welcome')->name('home');

// Endpoint masuk antrian
Route::get('/join', [DropController::class, 'join'])->name('join');

// Halaman Livewire Ruang Tunggu
Route::get('/waiting-room', WaitingRoom::class)->name('waiting-room');

Route::get('/checkout', function () {
    // Ambil ID sesi user
    $userId = session()->getId();
    
    // 1. VALIDASI GATEKEEPER: Apakah user ini punya token akses dari Redis?
    if (!Redis::get("checkout_token:{$userId}")) {
        // Jika tidak punya token, tendang kembali! (Penting untuk k6 nanti)
        return response("Akses Ditolak! Anda masih di antrian atau token kedaluwarsa.", 403);
    }

    try {
        // 2. MASUK KASIR: Transaksi & Database Lock
        $message = DB::transaction(function () use ($userId) {
            // Kunci baris sepatu ini (Pessimistic Locking)
            $product = Product::where('id', 1)->lockForUpdate()->first();

            if ($product->stock > 0) {
                // Kurangi stok
                $product->decrement('stock');
                
                // Hapus token akses agar tidak bisa beli 2 kali
                Redis::del("checkout_token:{$userId}");
                
                return "🎉 BERHASIL! Anda mendapat sepatu. Sisa stok di Gudang: " . $product->stock;
            }

            // Jika berhasil masuk kasir, tapi orang di depan memborong sisa stok
            Redis::del("checkout_token:{$userId}");
            return "😭 YAAH! Anda kalah cepat di kasir. Stok sudah habis.";
        });

        return "<h1>Status Transaksi</h1><p>{$message}</p><a href='/'>Kembali ke Awal</a>";

    } catch (\Exception $e) {
        return response("Terjadi kesalahan server: " . $e->getMessage(), 500);
    }
});

Route::get('/test-db-lock', function () {
    try {
        return DB::transaction(function () {
            // Kunci baris database (Pessimistic Locking)
            $product = \App\Models\Product::where('id', 1)->lockForUpdate()->first();

            if ($product->stock > 0) {
                // Kurangi stok
                $product->decrement('stock');
                return response('Berhasil beli! Sisa: ' . $product->stock, 200);
            }

            return response('Habis!', 400); // Bad Request jika stok 0
        });
    } catch (\Exception $e) {
        return response('Error', 500);
    }
});
