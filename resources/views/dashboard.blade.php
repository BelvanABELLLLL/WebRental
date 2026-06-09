@extends('layouts.user')

@section('content')
    <div class="min-h-screen bg-[#E8E8A0] py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="text-3xl font-bold mb-6">Selamat Datang, {{ auth()->user()->name }}!</h1>
                    
                    <div class="grid grid-cols-3 gap-6">
                        <div class="bg-blue-100 p-6 rounded-lg">
                            <h2 class="text-lg font-semibold mb-2">Total Produk</h2>
                            <p class="text-3xl font-bold text-blue-600">{{ $jumlahRental }}</p>
                        </div>
                        <div class="bg-green-100 p-6 rounded-lg">
                            <h2 class="text-lg font-semibold mb-2">Keranjang</h2>
                            <p class="text-3xl font-bold text-green-600">{{ $jumlahKeranjang }}</p>
                        </div>
                        <div class="bg-yellow-100 p-6 rounded-lg">
                            <h2 class="text-lg font-semibold mb-2">Peminjaman</h2>
                            <p class="text-3xl font-bold text-yellow-600">{{ $jumlahPeminjaman }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection