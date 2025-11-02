@extends('admin.layout.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

    <form action="{{ route('admin.produk.update', $product->id) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')

        <div>
            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ $product->name }}" class="border w-full p-2 rounded" required>
        </div>

        <div>
            <label>Harga</label>
            <input type="number" name="price" value="{{ $product->price }}" class="border w-full p-2 rounded" required>
        </div>

        <div>
            <label>Stok</label>
            <input type="number" name="stock" value="{{ $product->stock }}" class="border w-full p-2 rounded" required>
        </div>

        <div>
            <label>Barcode (Optional)</label>
            <input type="text" name="barcode" value="{{ $product->barcode }}" class="border w-full p-2 rounded">
        </div>

        <button class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">Update</button>
        <a href="{{ route('admin.produk.index') }}" class="text-gray-600 hover:underline ml-2">Batal</a>
    </form>
</div>
@endsection
