@extends('layouts.user')

@section('content')
    <div class="min-h-screen bg-[#E8E8A0] py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-900 rounded">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-900 rounded">{{ session('error') }}</div>
                @endif

                @if($carts->isEmpty())
                    <p class="text-slate-700">Keranjang Anda kosong.</p>
                @else
                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach($carts as $cart)
                            @php $barang = $cart->barang; @endphp
                            <div class="rounded-[32px] border border-black bg-lime-200 shadow-lg overflow-hidden">
                                <div class="h-52 overflow-hidden bg-slate-100">
                                    <img
                                        src="{{ $barang && $barang->foto ? asset('storage/' . $barang->foto) : 'https://via.placeholder.com/640x360.png?text=Foto+Produk' }}"
                                        alt="{{ $barang->nama_barang ?? 'Produk keranjang' }}"
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                                <div class="p-6">
                                    <h2 class="text-2xl font-bold mb-2 text-slate-900">{{ $barang->nama_barang ?? 'Produk tidak tersedia' }}</h2>
                                    <p class="text-sm text-slate-800 mb-3">Deskripsi: {{ $barang->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                    <p class="text-sm mb-1"><strong>Stok:</strong> {{ $barang->stok ?? '-' }}</p>
                                    <p class="text-sm mb-4"><strong>Harga:</strong> Rp {{ $barang ? number_format($barang->harga, 0, ',', '.') : '0' }}</p>

                                    <div class="space-y-3">
                                        <form action="{{ route('cart.destroy', $cart) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full rounded-2xl bg-rose-500 px-4 py-3 text-sm font-semibold text-white hover:bg-rose-400">Hapus dari Keranjang</button>
                                        </form>

                                        <a href="{{ route('cart.payment', $cart) }}" class="inline-flex w-full items-center justify-center rounded-2xl bg-orange-400 px-4 py-3 text-sm font-semibold text-slate-900 hover:bg-orange-300">Bayar & Pinjam</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
