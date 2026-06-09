@extends('layouts.admin')

@section('content')
<div class="bg-[#D9D96D] min-h-screen p-4">

    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-4 rounded-3xl border border-black bg-white p-6 shadow-md md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold">Kelola Produk</h1>
                <p class="text-sm text-slate-600">Tambahkan, ubah, atau hapus produk agar katalog admin lebih lengkap.</p>
            </div>

            <a href="{{ route('admin.barang.create') }}" class="rounded-2xl bg-black px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">
                Buat Produk
            </a>
        </div>

        <div class="rounded-3xl border border-black bg-white p-6 shadow-md">
            <form method="GET" action="{{ route('admin.barang.index') }}" class="flex flex-col gap-4 md:flex-row md:items-center">
                <div class="relative flex-1">
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama produk"
                        class="w-full rounded-2xl border border-black px-4 py-3 pr-12 outline-none focus:border-green-500"
                    >
                    <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
                </div>
                <button type="submit" class="rounded-2xl bg-black px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">
                    Cari
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            @foreach ($barangs as $barang)
                <div class="group overflow-hidden rounded-[32px] border border-black bg-white shadow-lg">
                    <div class="h-52 overflow-hidden bg-slate-100">
                        <img
                            src="{{ $barang->foto ? asset('storage/' . $barang->foto) : 'https://via.placeholder.com/640x360.png?text=Foto+Produk' }}"
                            alt="{{ $barang->nama_barang }}"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                        >
                    </div>
                    <div class="p-6">
                        <h2 class="text-2xl font-bold mb-2">{{ $barang->nama_barang }}</h2>
                        <p class="text-sm text-slate-600 mb-4">{{ $barang->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                        <div class="mb-4 flex flex-wrap gap-3 text-sm">
                            <span class="rounded-full bg-lime-100 px-3 py-1 font-semibold text-emerald-800">Stok: {{ $barang->stok }}</span>
                            <span class="rounded-full bg-amber-100 px-3 py-1 font-semibold text-orange-800">Rp {{ number_format($barang->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.barang.edit', $barang) }}" class="inline-flex min-w-[110px] items-center justify-center rounded-2xl bg-emerald-400 px-4 py-3 text-sm font-semibold text-black hover:bg-emerald-300">
                                Edit
                            </a>
                            <form id="delete-form-{{ $barang->id }}" action="{{ route('admin.barang.destroy', $barang) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="button" data-form-id="delete-form-{{ $barang->id }}" data-name="{{ $barang->nama_barang }}" class="delete-button inline-flex min-w-[110px] items-center justify-center rounded-2xl bg-red-500 px-4 py-3 text-sm font-semibold text-white hover:bg-red-600">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div id="delete-confirmation-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4 py-6">
        <div class="w-full max-w-lg rounded-[32px] border-2 border-black bg-lime-200 p-8 shadow-2xl">
            <h2 class="text-3xl font-bold mb-4">Yakin mau menghapus produk?</h2>
            <p class="mb-8 text-base text-slate-800">Produk yang dihapus tidak bisa dikembalikan lagi.</p>
            <div class="flex justify-center gap-4">
                <button id="confirm-delete" class="rounded-2xl bg-lime-500 px-8 py-3 text-sm font-semibold text-black hover:bg-lime-400">Selesai</button>
                <button id="cancel-delete" class="rounded-2xl bg-red-500 px-8 py-3 text-sm font-semibold text-white hover:bg-red-600">Batal</button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('delete-confirmation-modal');
        let activeFormId = null;

        document.querySelectorAll('.delete-button').forEach(button => {
            button.addEventListener('click', function () {
                activeFormId = this.dataset.formId;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        document.getElementById('cancel-delete').addEventListener('click', function () {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            activeFormId = null;
        });

        document.getElementById('confirm-delete').addEventListener('click', function () {
            if (!activeFormId) return;
            const form = document.getElementById(activeFormId);
            if (form) {
                form.submit();
            }
        });
    });
</script>
@endsection