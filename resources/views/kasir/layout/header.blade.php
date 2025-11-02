<header class="bg-blue-600 text-white shadow p-4 flex justify-between items-center">
    <h1 class="text-xl font-semibold">💰 Sistem Kasir</h1>
    <nav class="space-x-4">
        <a href="{{ route('kasir.dashboard') }}" class="hover:underline">Dashboard</a>
        <a href="{{ route('kasir.riwayat') }}" class="hover:underline">Riwayat</a>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Logout</button>
        </form>
    </nav>
</header>
