{{-- resources/views/dashboard.blade.php --}}
<x-layout>
    <h1 class="text-2xl font-bold mb-4">Dashboard Anda</h1>

    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
        <form action="{{ route('notes.search') }}" method="GET">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Catatan Publik</label>
            <div class="flex">
                <input type="text" name="q" id="search" 
                       class="flex-grow block w-full rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                       placeholder="Cari...">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">Cari</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-3">Buat Catatan Baru</h2>
            
            <form action="{{ route('notes.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700">Judul</label>
                    <input type="text" name="title" id="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                </div>
                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700">Konten</label>
                    <textarea name="content" id="content" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Note"></textarea>
                </div>
                <div class="mb-4">
                    <input type="checkbox" name="is_public" id="is_public" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <label for="is_public" class="ml-2 text-sm text-gray-700">Publikasikan?</label>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-3">Catatan Anda</h2>
            <ul class="space-y-3">
                @forelse (Auth::user()->notes as $note)
                    <li class="flex justify-between items-center p-3 bg-gray-50 rounded-md">
                        <div>
                            <a href="{{ route('notes.show', $note->id) }}" class="font-medium text-blue-600 hover:underline">{{ $note->title }}</a>
                            <span class="text-xs text-gray-500 ml-2">({{ $note->is_public ? 'Publik' : 'Pribadi' }})</span>
                        </div>
                        <div>
                            <a href="{{ route('notes.destroy', $note->id) }}" 
                               class="text-sm text-red-500 hover:underline" 
                               onclick="return confirm('Anda yakin ingin menghapus ini?')">
                                Hapus
                            </a>
                        </div>
                    </li>
                @empty
                    <p class="text-gray-500">Anda belum punya catatan.</p>
                @endforelse
            </ul>
        </div>
    </div>
</x-layout>