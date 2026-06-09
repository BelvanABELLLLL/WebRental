<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(): View
    {
        $peminjamans = Peminjaman::with('barang')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function store(): RedirectResponse
    {
        $carts = Cart::with('barang')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        $created = 0;

        foreach ($carts as $cart) {
            $barang = $cart->barang;

            if (! $barang || $barang->stok <= 0) {
                continue;
            }

            Peminjaman::create([
                'user_id' => Auth::id(),
                'barang_id' => $barang->id,
                'tanggal_pinjam' => Carbon::today(),
                'tanggal_kembali' => Carbon::today()->addWeek(),
                'status' => 'pending',
            ]);

            $barang->decrement('stok');
            $cart->delete();
            $created++;
        }

        if ($created === 0) {
            return back()->with('error', 'Semua item di keranjang habis stok.');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dibuat. Tunggu konfirmasi admin.');
    }

    public function storeFromCart(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $barang = $cart->barang;

        if (! $barang || $barang->stok <= 0) {
            return back()->with('error', 'Barang tidak tersedia untuk dipinjam.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:' . $barang->harga],
        ], [
            'amount.min' => 'Uang harus minimal Rp ' . number_format($barang->harga, 0, ',', '.'),
            'amount.required' => 'Masukkan jumlah uang yang dibayar.',
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'barang_id' => $barang->id,
            'tanggal_pinjam' => Carbon::today(),
            'tanggal_kembali' => Carbon::today()->addWeek(),
            'status' => 'pending',
            'jumlah_bayar' => $validated['amount'],
            'link' => null,
        ]);

        $barang->decrement('stok');
        $cart->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Item berhasil dipinjam. Tunggu konfirmasi admin.');
    }

    public function cancel(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Peminjaman hanya bisa dibatalkan saat sedang diproses.');
        }

        $barang = $peminjaman->barang;

        if ($barang) {
            $barang->increment('stok');
        }

        $peminjaman->update(['status' => 'dikembalikan']);

        return back()->with('success', 'Peminjaman dibatalkan dan uang dikembalikan.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($peminjaman->status, ['pending'])) {
            return back()->with('error', 'Peminjaman hanya dapat dihapus setelah selesai atau dibatalkan.');
        }

        $peminjaman->delete();

        return back()->with('success', 'Peminjaman dihapus dari daftar.');
    }
}
