{{-- resources/views/search/results.blade.php --}}
<x-guest>
    <h1 class="text-2xl font-bold mb-4">Hasil Pencarian</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        {{-- <a href="/dashboard" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Kembali ke Dashboard</a> --}}

        {{-- Menampilkan query pencarian dari URL --}}
        <h2 class="text-xl font-semibold mb-3">Hasil untuk: <span class="font-mono bg-gray-100 p-1">{{ request('q') }}</span></h2>
        
        <ul class="space-y-3">
            @forelse ($notes as $note)
                <li class="flex justify-between items-center p-3 bg-gray-50 rounded-md">
                    <div>
                        <a href="{{ route('notes.show', $note->id) }}" class="font-medium text-blue-600 hover:underline">{{ $note->title }}</a>

                        <span class="text-xs text-gray-500 ml-2">(ID: {{ $note->id }} | Publik: {{ $note->is_public ? 'Ya' : 'Tidak' }})</span>
                    </div>
                </li>
            @empty
                <p class="text-gray-500">Tidak ada catatan publik yang cocok ditemukan.</p>
            @endforelse
        </ul>
    </div>
</x-guest>