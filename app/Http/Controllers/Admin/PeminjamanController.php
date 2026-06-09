<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function index(): View
    {
        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function confirm(Peminjaman $peminjaman): RedirectResponse
    {
        $link = $peminjaman->barang?->link;

        $peminjaman->update([
            'status' => 'disetujui',
            'link' => $link,
        ]);

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->barang) {
            $peminjaman->barang->increment('stok');
        }

        $peminjaman->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman ditolak.');
    }
}
