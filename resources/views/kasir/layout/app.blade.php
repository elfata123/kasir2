
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir Panel')</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    {{-- Header --}}
    @include('kasir.layout.header')

    {{-- Main Content --}}
    <main class="flex-grow p-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('kasir.layout.footer')

    {{-- Script tambahan --}}
    @stack('scripts')
</body>
</html>
