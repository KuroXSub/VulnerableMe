{{-- resources/views/notes/show_guest.blade.php --}}
<x-guest>
    {{-- Menggunakan max-w-4xl agar lebih lebar dan konsisten dengan welcome --}}
    <div class="max-w-4xl mx-auto p-4">

        {{-- Tombol Kembali yang Lebih Jelas --}}
        <a href="{{ route('welcome') }}" class="inline-flex items-center text-blue-600 hover:underline mb-4 group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke semua catatan
        </a>
        
        {{-- Kartu Konten Catatan --}}
        <div class="bg-white p-8 rounded-lg shadow-md mb-6">
            <h1 class="text-3xl font-bold mb-2">{{ $note->title }}</h1>
            <p class="text-sm text-gray-500 mb-4">
                Oleh: {{ $note->user->name }} | Dibuat: {{ $note->created_at->format('d M Y') }}
            </S>

            <hr class="my-4">

            {{-- Konten (Rentan Stored XSS dari Catatan) --}}
            <div class="prose max-w-none">
                {!! $note->content !!}
            </div>
        </div>

        {{-- Kartu Form Komentar --}}
        <div class="bg-white p-8 rounded-lg shadow-md mb-6">
            <h2 class="text-2xl font-semibold mb-4">Tinggalkan Komentar</h2>
            <form action="{{ route('guest.notes.comment', $note->id) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="guest_name" class="block text-sm font-medium text-gray-700">Nama Anda</label>
                        <input type="text" name="guest_name" id="guest_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required 
                               placeholder="Nama">
                    </div>
                </div>
                <div class="mb-4">
                    <label for="body" class="block text-sm font-medium text-gray-700">Komentar</label>
                    <textarea name="body" id="body" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required 
                              placeholder="Komentar..."></textarea>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Kirim Komentar</button>
            </form>
        </div>

        {{-- Kartu Daftar Komentar --}}
        <div class="bg-white p-8 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold mb-4">Komentar ({{ $note->comments->count() }})</h2>
            
            {{-- PERBAIKAN: Mengganti 'classs' menjadi 'class' --}}
            <div class="space-y-6">
                @forelse ($note->comments as $comment)
                    <div class="flex space-x-3">
                        <div class="flex-shrink-0">
                            {{-- Icon user sederhana --}}
                            <span class="inline-block h-10 w-10 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center">
                                <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </span>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-800">{{ $comment->guest_name }}</p>
                            <p class="text-xs text-gray-500 mb-2">{{ $comment->created_at->diffForHumans() }}</p>

                            {{-- Konten Komentar (Rentan Stored XSS dari Komentar) --}}
                            <div class="text-gray-700 prose prose-sm max-w-none">
                                {!! $comment->body !!}
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada komentar.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-guest>