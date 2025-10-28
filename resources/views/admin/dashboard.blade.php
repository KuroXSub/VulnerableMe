{{-- resources/views/admin/dashboard.blade.php --}}

{{-- Kita gunakan layout 'x-layout' (untuk user login), bukan 'x-guest-layout' --}}
<x-layout> 
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Admin Dashboard</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        {{-- KARTU 1: BUAT USER (RENTAN PLAIN TEXT PASSWORD) --}}
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-3 text-red-600">Buat User Baru</h2>
            
            <form action="{{ route('admin.store_user') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="text" name="password" id="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required placeholder="Masukkan password... )">
                </div>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Buat User</button>
            </form>
        </div>

        <div class="space-y-6">
            {{-- 2A: SSRF --}}
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-3 text-red-600">Catatan URL</h2>
                <form action="{{ route('admin.fetch_note') }}" method="GET" target="_blank">
                    <label for="url" class="block text-sm font-medium text-gray-700 mb-2">Impor Catatan dari URL</label>
                    <input type="text" name="url" id="url" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="URL">
                    <button type="submit" class="mt-3 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Ambil Data</button>
                </form>
            </div>

            {{-- 2B: Insecure File Upload --}}
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-3 text-red-600">File Upload</h2>
                <form action="{{ route('admin.handle_upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label for="admin_file" class="block text-sm font-medium text-gray-700 mb-2">Upload File</label>
                    <input type="file" name="admin_file" id="admin_file" class="mt-1 block w-full text-sm">
                    <button type="submit" class="mt-3 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Upload</button>
                </form>
            </div>
            
            {{-- 2C: .env Leak --}}
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-3 text-red-600">Search Config</h2>
                <a href="{{ route('admin.show_config') }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Config</a>
            </div>
        </div>

        {{-- KARTU 3: DAFTAR USER (untuk melihat hasil) --}}
        <div class="bg-white p-6 rounded-lg shadow-md lg:col-span-2">
            <h2 class="text-xl font-semibold mb-3">Manajemen User</h2>
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th classs="px-4 py-2 text-left">ID</th>
                        <th classs="px-4 py-2 text-left">Nama</th>
                        <th classs="px-4 py-2 text-left">Email</th>
                        <th classs="px-4 py-2 text-left">Role</th>
                        <th classs="px-4 py-2 text-left">Password</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-4 py-2">{{ $user->id }}</td>
                            <td class="px-4 py-2">{{ $user->name }}</td>
                            <td class="px-4 py-2">{{ $user->email }}</td>
                            <td class="px-4 py-2">{{ $user->role }}</td>
                            <td class="px-4 py-2 text-red-500 font-mono">
                                (Lihat di database)
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</x-layout>