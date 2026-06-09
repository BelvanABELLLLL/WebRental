@extends('layouts.admin')

@section('content')
    <div class="bg-[#D9D96D]">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="rounded-[32px] border-2 border-black bg-[#F8D7DA] p-8 shadow-lg">
                <h1 class="mb-6 text-4xl font-black">
                    Selamat Datang, Admin!
                </h1>

                <p class="mb-2">
                    Status web sekarang adalah:
                </p>

                <p class="mb-2 font-bold">
                    Jumlah user: {{ $jumlahUser }}
                </p>

                <p class="mb-12 font-bold">
                    Jumlah produk: {{ $jumlahBarang }}
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('admin.barang.index') }}"
                        class="rounded-2xl bg-teal-200 px-12 py-4 text-center min-w-[220px] font-semibold hover:bg-teal-300">
                        Kelola Produk
                    </a>

                    <a href="{{ route('admin.peminjaman.index') }}"
                        class="rounded-2xl bg-teal-200 px-12 py-4 text-center min-w-[220px] font-semibold hover:bg-teal-300">
                        Kelola Peminjaman
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection