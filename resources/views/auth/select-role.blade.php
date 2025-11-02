<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg text-center">
        <h1 class="text-2xl font-bold mb-6">Pilih Role Login</h1>
        <div class="space-x-4">
            <a href="{{ route('login.role', 'admin') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Admin</a>
            <a href="{{ route('login.role', 'kasir') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">Kasir</a>
        </div>
    </div>
</body>
</html>
