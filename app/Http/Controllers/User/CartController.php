<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $carts = Cart::with('barang')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart.index', compact('carts'));
    }

    public function store(Barang $barang): RedirectResponse
    {
        if ($barang->stok <= 0) {
            return back()->with('error', 'Stok barang tidak tersedia.');
        }

        Cart::firstOrCreate([
            'user_id' => Auth::id(),
            'barang_id' => $barang->id,
        ]);

        return back()->with('success', 'Barang ditambahkan ke keranjang.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Item keranjang dihapus.');
    }

    public function payment(Cart $cart): View
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        return view('cart.payment', compact('cart'));
    }
}
