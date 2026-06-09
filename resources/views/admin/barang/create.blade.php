<x-app-layout>

<div class="p-6 bg-[#f3f3d3] min-h-screen">
    <div class="mx-auto max-w-2xl rounded-3xl border border-black bg-white p-8 shadow-lg">
        <h1 class="text-3xl font-bold mb-6">Tambah Produk</h1>

        <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid gap-4">
                <input
                    type="text"
                    name="nama_barang"
                    placeholder="Nama Produk"
                    class="border border-black p-3 w-full rounded-lg"
                    required>

                <input
                    type="number"
                    name="harga"
                    placeholder="Harga (misalnya 100000)"
                    class="border border-black p-3 w-full rounded-lg"
                    min="0"
                    required>

                <label class="text-sm font-semibold">Foto Produk</label>
                <input
                    type="file"
                    name="foto"
                    accept="image/*"
                    class="border border-black p-2 w-full rounded-lg bg-white">

                <textarea
                    name="deskripsi"
                    placeholder="Deskripsi produk"
                    class="border border-black p-3 w-full rounded-lg h-32"></textarea>

                <input
                    type="text"
                    name="link"
                    placeholder="Link produk"
                    class="border border-black p-3 w-full rounded-lg">

                <input
                    type="number"
                    name="stok"
                    placeholder="Stok"
                    class="border border-black p-3 w-full rounded-lg"
                    min="0"
                    required>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.barang.index') }}" class="rounded bg-gray-200 px-5 py-3 text-sm font-semibold text-black hover:bg-gray-300">Batal</a>
                    <button type="submit" class="rounded bg-green-500 px-5 py-3 text-sm font-semibold text-white hover:bg-green-600">Simpan Produk</button>
                </div>
            </div>
        </form>
    </div>
</div>

</x-app-layout>