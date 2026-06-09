@extends('layouts.user')

@section('content')
    <div class="min-h-screen bg-[#E8E8A0] py-12">
        <div class="mx-auto max-w-md px-4 sm:px-6 lg:px-8">
            <div class="rounded-[32px] border-2 border-black bg-[#E3E3E3] p-8 shadow-lg">
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-900 rounded">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-900 rounded">{{ session('error') }}</div>
                @endif

                <div class="mb-6 rounded-3xl border border-black bg-white p-6 text-center">
                    <p class="text-sm uppercase tracking-[0.25em] text-slate-600">Pembayaran {{ $cart->barang->nama_barang }}</p>
                    <p class="mt-4 text-3xl font-black text-slate-900">Rp {{ number_format($cart->barang->harga, 0, ',', '.') }}</p>
                </div>

                <form action="{{ route('cart.peminjaman', $cart) }}" method="POST">
                    @csrf

                    <div class="mb-6 rounded-3xl border border-black bg-white p-6">
                        <label for="amount" class="block text-sm font-semibold text-slate-800">Masukkan uang</label>
                        <input
                            id="amount"
                            name="amount"
                            type="number"
                            min="{{ $cart->barang->harga }}"
                            step="100"
                            value="{{ old('amount', $cart->barang->harga) }}"
                            class="mt-3 w-full rounded-2xl border border-black bg-slate-100 px-4 py-3 text-lg text-slate-900"
                        />
                        @error('amount')
                            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('cart.index') }}" class="inline-flex flex-1 items-center justify-center rounded-2xl border border-black bg-red-500 px-4 py-3 text-sm font-semibold text-white hover:bg-red-600">Batal</a>
                        <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-2xl bg-green-500 px-4 py-3 text-sm font-semibold text-black hover:bg-green-400">Bayar</button>
                    </div>
                </form>

                <p class="mt-6 text-sm text-slate-700">Pastikan jumlah uang yang dimasukkan minimal Rp {{ number_format($cart->barang->harga, 0, ',', '.') }} agar peminjaman dapat dilakukan.</p>
            </div>
        </div>
    </div>
@endsection
