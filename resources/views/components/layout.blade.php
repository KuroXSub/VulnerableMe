{{-- resources/views/components/layout.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VulnerableMe</title>
    {{-- Kita pakai Tailwind CSS agar terlihat modern dan bersih --}}
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="/dashboard" class="text-xl font-bold text-blue-600">VulnerableMe</a>
            <div class="space-x-4">
                @auth
                    <a href="/dashboard" class="hover:text-blue-500">Dashboard</a>
                    <a href="/admin/dashboard" class="hover:text-blue-500">Admin</a>

                    <form action="/logout" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-red-500">Logout</button>
                    </form>
                @else
                    <a href="/login" class="hover:text-blue-500">Login</a>
                    <a href="/register" class="hover:text-blue-500">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-4 mt-6">

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{ $slot }}
        
    </main>

    <script src="{{ mix('js/app.js') }}" defer></script>
</body>
</html>