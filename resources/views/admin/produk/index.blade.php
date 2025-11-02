@extends('admin.layout.app')

@section('content')
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                📦 Daftar Produk
            </h1>

            {{-- Tombol Tambah Produk --}}
            <a href="{{ route('admin.produk.create') }}"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 via-blue-600 to-blue-500 text-black font-semibold px-5 py-2.5 rounded-lg shadow-lg hover:from-indigo-700 hover:via-blue-700 hover:to-blue-600 transition duration-200 ease-in-out">
                <i class="fas fa-plus text-white"></i>
                <span>Tambah Produk</span>
            </a>

        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 mb-4 rounded-md">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel produk --}}
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full border-collapse text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="border px-4 py-2 text-left">Nama</th>
                        <th class="border px-4 py-2 text-left">Harga</th>
                        <th class="border px-4 py-2 text-center">Stok</th>
                        <th class="border px-4 py-2 text-left">Barcode</th>
                        <th class="border px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2">{{ $p->name }}</td>
                            <td class="border px-4 py-2">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                            <td class="border px-4 py-2 text-center">{{ $p->stock }}</td>
                            <td class="border px-4 py-2">{{ $p->barcode ?? '-' }}</td>
                            <td class="border px-4 py-2 text-center space-x-2">
                                <a href="{{ route('admin.produk.edit', $p->id) }}"
                                    class="inline-block bg-blue-500 hover:bg-blue-600 text-black text-xs px-3 py-1 rounded-md transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin hapus produk ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-black text-xs px-3 py-1 rounded-md transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">
                                Belum ada produk yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
