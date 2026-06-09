@extends('layouts.user')

@section('content')
    <div class="min-h-screen bg-[#E8E8A0] py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('barang.list') }}" class="mb-6">
                    <div class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..." class="border rounded px-3 py-2 w-full" />
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Cari</button>
                    </div>
                </form>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @forelse($barangs as $barang)
                        <div class="rounded-[32px] border border-black bg-[#d8fbd9] shadow-lg overflow-hidden">
                            <div class="h-52 overflow-hidden bg-slate-100">
                                <img
                                    src="{{ $barang->foto ? asset('storage/' . $barang->foto) : 'https://via.placeholder.com/640x360.png?text=Foto+Produk' }}"
                                    alt="{{ $barang->nama_barang }}"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                            <div class="p-6">
                                <h2 class="text-2xl font-bold mb-2">{{ $barang->nama_barang }}</h2>
                                <p class="text-sm text-slate-800 mb-3">{{ $barang->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                <p class="text-sm mb-1"><strong>Stok:</strong> {{ $barang->stok }}</p>
                                <p class="text-sm mb-4"><strong>Harga:</strong> Rp {{ number_format($barang->harga, 0, ',', '.') }}</p>
                                <form action="{{ route('cart.store', $barang) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full rounded-2xl bg-sky-500 px-4 py-3 text-sm font-semibold text-white hover:bg-sky-400">Tambah ke Keranjang</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full rounded-[32px] border border-black bg-white p-8 text-center text-slate-700">
                            Barang tidak ditemukan.
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $barangs->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
