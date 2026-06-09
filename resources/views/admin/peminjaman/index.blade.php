@extends('layouts.admin')

@section('content')
    <div class="bg-[#D9D96D] py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-900 rounded">{{ session('success') }}</div>
                @endif

                @if($peminjamans->isEmpty())
                    <p>Belum ada peminjaman yang perlu dikonfirmasi.</p>
                @else
                    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach($peminjamans as $peminjaman)
                            <div class="rounded-[32px] border border-black bg-[#d8fbd9] shadow-lg overflow-hidden">
                                <div class="h-52 bg-slate-100 overflow-hidden">
                                    <img
                                        src="{{ $peminjaman->barang->foto ? asset('storage/' . $peminjaman->barang->foto) : 'https://via.placeholder.com/640x360.png?text=Foto+Produk' }}"
                                        alt="{{ $peminjaman->barang->nama_barang }}"
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                                <div class="p-6">
                                    <h2 class="text-2xl font-bold mb-2">{{ $peminjaman->barang->nama_barang }}</h2>
                                    <p class="text-sm text-slate-800 mb-3">{{ $peminjaman->barang->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                                    <p class="text-sm mb-1"><strong>Stok:</strong> {{ $peminjaman->barang->stok }}</p>
                                    <p class="text-sm mb-3"><strong>Harga:</strong> Rp {{ number_format($peminjaman->barang->harga, 0, ',', '.') }}</p>
                                    <p class="text-sm text-slate-700 mb-4">Permintaan dari <span class="font-semibold">{{ $peminjaman->user->name }}</span></p>
                                    <p class="mb-4 inline-flex rounded-full border border-black bg-white px-3 py-2 text-sm font-semibold {{ $peminjaman->status === 'pending' ? 'text-slate-900' : ($peminjaman->status === 'disetujui' ? 'text-emerald-800' : 'text-red-800') }}">
                                        {{ ucfirst($peminjaman->status) }}
                                    </p>
                                    @if($peminjaman->status === 'pending')
                                        <div class="flex flex-wrap gap-3">
                                            <form action="{{ route('admin.peminjaman.confirm', $peminjaman) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex min-w-[110px] items-center justify-center rounded-2xl bg-emerald-400 px-4 py-3 text-sm font-semibold text-black hover:bg-emerald-300">
                                                    Terima
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.peminjaman.reject', $peminjaman) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex min-w-[110px] items-center justify-center rounded-2xl bg-red-500 px-4 py-3 text-sm font-semibold text-white hover:bg-red-600">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="rounded-2xl bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-800">
                                            Tidak ada aksi. Status sudah {{ $peminjaman->status }}.
                                        </div>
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
