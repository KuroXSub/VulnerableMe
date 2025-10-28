{{-- resources/views/welcome.blade.php --}}
<x-guest>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="md:col-span-1 space-y-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Selamat Datang
            </h1>

            <div class="bg-white p-5 rounded-lg shadow-md">
                <form action="{{ route('notes.search') }}" method="GET">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Cari Catatan</label>
                    <div class="flex">
                        <input type="text" name="q" id="search" 
                               class="flex-grow block w-full rounded-l-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                               placeholder="Cari...">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="md:col-span-2">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700">Catatan Terbaru</h2>
            <div class="space-y-4">
                @forelse ($notes as $note)
                    <div class="bg-white p-5 rounded-lg shadow-md transition-shadow hover:shadow-lg">
                        <div class="flex justify-between items-center">
                            <a href="{{ route('guest.notes.show', $note->id) }}" class="text-xl font-bold text-blue-700 hover:underline">
                                {{ $note->title }}
                            </a>
                            
                            @if (!$note->is_public)
                                <span class="ml-2 text-xs font-bold bg-red-100 text-red-700 px-2 py-1 rounded-full animate-pulse">
                                    BOCOR
                                </span>
                            @endif
                        </div>
                        
                        <p class="text-gray-600 mt-2">
                            {{ Str::limit($note->content, 150) }}
                        </p>
                        
                        <div class="text-sm text-gray-500 mt-3 pt-3 border-t border-gray-100">
                            Oleh: {{ $note->user->name }} | {{ $note->created_at->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-5 rounded-lg shadow-md text-center">
                        <p class="text-gray-500">Belum ada catatan untuk ditampilkan.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-guest>