@extends('admin.layout.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Tambah Produk</h1>

    <form action="{{ route('admin.produk.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label>Nama Produk</label>
            <input type="text" name="name" class="border w-full p-2 rounded" required>
        </div>

        <div>
            <label>Harga</label>
            <input type="number" name="price" class="border w-full p-2 rounded" required>
        </div>

        <div>
            <label>Stok</label>
            <input type="number" name="stock" class="border w-full p-2 rounded" required>
        </div>

        <div>
            <label>Barcode (Optional)</label>
            <input type="text" name="barcode" class="border w-full p-2 rounded">
        </div>

        <button class="bg-green-600 text-black px-4 py-2 rounded hover:bg-green-700">Simpan</button>
        <a href="{{ route('admin.produk.index') }}" class="text-gray-600 hover:underline ml-2">Batal</a>
    </form>
</div>
@endsection
