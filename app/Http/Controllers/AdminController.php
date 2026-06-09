<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $jumlahUser = User::count();
        $jumlahBarang = Product::count();

        return view('admin.dashboard', compact(
            'jumlahUser',
            'jumlahBarang'
        ));
    }
}