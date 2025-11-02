@extends('kasir.layout.app')

@section('title', 'Transaksi Kasir')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">🧾 Transaksi Penjualan</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('kasir.transaksi.store') }}" method="POST" id="transaksiForm">
        @csrf

        <div id="produk-container" class="space-y-4 mb-4">
            <div class="produk-item flex gap-3 items-center">
                <select name="items[0][product_id]" class="w-2/3 border rounded p-2">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            data-price="{{ $product->price }}">
                            {{ $product->name }} - Rp {{ number_format($product->price,0,',','.') }}
                            (stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
                <input type="number" name="items[0][quantity]" class="w-1/6 border rounded p-2" min="1" placeholder="Qty">
                <input type="text" name="items[0][subtotal]" class="w-1/4 border rounded p-2 bg-gray-100 text-right" placeholder="Subtotal" readonly>
                <button type="button" class="text-red-500 font-bold remove-item hidden">&times;</button>
            </div>
        </div>

        <button type="button" id="add-product"
            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mb-4">
            + Tambah Produk
        </button>

        <div class="border-t pt-4 mt-4">
            <div class="flex justify-between items-center mb-2">
                <span class="font-semibold text-lg">Total:</span>
                <span id="totalDisplay" class="text-xl font-bold text-blue-600">Rp 0</span>
            </div>

            <label class="block font-semibold mt-4 mb-1">Uang Dibayar</label>
            <input type="number" name="paid" class="w-full border rounded p-2" required>

            <div class="flex justify-end mt-6">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    💾 Simpan Transaksi
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let index = 1;

    // Tambah baris produk baru
    document.getElementById('add-product').addEventListener('click', function () {
        const container = document.getElementById('produk-container');
        const item = document.querySelector('.produk-item').cloneNode(true);

        item.querySelectorAll('input, select').forEach(input => {
            const name = input.getAttribute('name');
            if (name) input.setAttribute('name', name.replace(/\d+/, index));
            if (input.tagName === 'INPUT') input.value = '';
        });

        item.querySelector('.remove-item').classList.remove('hidden');
        container.appendChild(item);
        index++;
    });

    // Hapus baris produk
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.parentElement.remove();
            hitungTotal();
        }
    });

    // Update subtotal & total otomatis
    document.addEventListener('change', function (e) {
        if (e.target.matches('select, input[name*="quantity"]')) {
            const itemRow = e.target.closest('.produk-item');
            const select = itemRow.querySelector('select');
            const quantity = parseInt(itemRow.querySelector('input[name*="quantity"]').value) || 0;
            const price = parseFloat(select.selectedOptions[0]?.dataset.price || 0);
            const subtotal = price * quantity;
            itemRow.querySelector('input[name*="subtotal"]').value = subtotal ? subtotal.toLocaleString('id-ID') : '';
            hitungTotal();
        }
    });

    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('input[name*="subtotal"]').forEach(input => {
            const val = parseFloat(input.value.replace(/[^\d]/g, '')) || 0;
            total += val;
        });
        document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
});
</script>
@endsection