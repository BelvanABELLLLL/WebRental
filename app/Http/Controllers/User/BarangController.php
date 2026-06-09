<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $query = Barang::query();

        if ($search = $request->query('search')) {
            $query->where('nama_barang', 'like', "%{$search}%");
        }

        $barangs = $query->where('stok', '>', 0)->paginate(10);

        return view('barang.index', compact('barangs'));
    }
}
