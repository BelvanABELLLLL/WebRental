@extends('layouts.user')

@section('content')
    <div class="min-h-screen bg-[#E8E8A0] py-12\">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-900 rounded">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-900 rounded">{{ session('error') }}</div>
                @endif

                @if($peminjamans->isEmpty())
                    <p>Belum ada peminjaman.</p>
                @else
                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach($peminjamans as $peminjaman)
                            @php
                                $barang = $peminjaman->barang;
                                $isPending = $peminjaman->status === 'pending';
                                $isApproved = $peminjaman->status === 'disetujui';
                                $isRejected = $peminjaman->status === 'ditolak';
                                $isCancelled = $peminjaman->status === 'dikembalikan';
                                $refundAmount = $peminjaman->jumlah_bayar;
                                $changeAmount = max(0, $peminjaman->jumlah_bayar - ($barang->harga ?? 0));
                            @endphp

                            <div class="rounded-[32px] border border-black bg-[#d8fbd9] shadow-lg overflow-hidden">
                                <div class="h-52 bg-slate-100 overflow-hidden">
                                    <img
                                        src="{{ $barang && $barang->foto ? asset('storage/' . $barang->foto) : 'https://via.placeholder.com/640x360.png?text=Foto+Produk' }}"
                                        alt="{{ $barang->nama_barang ?? 'Produk peminjaman' }}"
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                                <div class="p-6">
                                    <h2 class="text-2xl font-bold mb-2">{{ $barang->nama_barang ?? 'Produk tidak tersedia' }}</h2>
                                    <p class="text-sm text-slate-800 mb-3">{{ $barang->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                    <p class="text-sm mb-1"><strong>Tanggal Pinjam:</strong> {{ $peminjaman->tanggal_pinjam }}</p>
                                    <p class="text-sm mb-4"><strong>Tanggal Kembali:</strong> {{ $peminjaman->tanggal_kembali }}</p>

                                    @if($isPending)
                                        <div class="mb-4 rounded-3xl border border-black bg-white p-4 text-slate-900">
                                            <p class="font-semibold">Sedang dalam proses peminjaman...</p>
                                        </div>
                                        <form action="{{ route('peminjaman.cancel', $peminjaman) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full rounded-2xl bg-red-500 px-4 py-3 text-sm font-semibold text-white hover:bg-red-600">Batalkan peminjaman</button>
                                        </form>
                                    @elseif($isApproved)
                                        <div class="mb-4 rounded-3xl border border-black bg-[#b7f4a7] p-4 text-slate-900">
                                            <p class="font-semibold">Peminjaman diterima admin.</p>
                                        </div>
                                        <div class="space-y-3">
                                            <div class="rounded-2xl bg-white p-4 text-center font-semibold text-slate-900">
                                                Uang kembalian: Rp {{ number_format($changeAmount, 0, ',', '.') }}
                                            </div>
                                            @if($peminjaman->link)
                                                <a href="{{ $peminjaman->link }}" target="_blank" class="block rounded-2xl bg-slate-100 px-4 py-3 text-center text-sm font-semibold text-slate-900 hover:bg-slate-200">Link produk</a>
                                            @else
                                                <div class="rounded-2xl bg-slate-100 px-4 py-3 text-center text-sm text-slate-700">Link produk belum tersedia.</div>
                                            @endif
                                            <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="block w-full rounded-2xl bg-red-500 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-red-600">Tutup</button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="mb-4 rounded-3xl border border-black bg-white p-4 text-slate-900">
                                            <p class="font-semibold">{{ $isRejected ? 'Peminjaman ditolak admin.' : 'Peminjaman dibatalkan pengguna.' }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-slate-100 p-4 text-center font-semibold text-slate-900">
                                            Uang dikembalikan: Rp {{ number_format($refundAmount, 0, ',', '.') }}
                                        </div>
                                        <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST" class="mt-4">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-red-500 px-4 py-3 text-sm font-semibold text-white hover:bg-red-600">Tutup</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
