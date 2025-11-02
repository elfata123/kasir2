<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login {{ ucfirst($role) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-96">
        <h1 class="text-2xl font-bold text-center mb-6">Login {{ ucfirst($role) }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process', $role) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Username</label>
                <input type="text" name="username" class="w-full border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Password</label>
                <input type="password" name="password" class="w-full border-gray-300 rounded-lg" required>
            </div>

            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">Login</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('select.role') }}" class="text-sm text-gray-600 hover:underline">← Kembali</a>
        </div>
    </div>
</body>
</html>
