{{-- resources/views/notes/show.blade.php --}}
<x-guest>
    <div class="bg-white p-8 rounded-lg shadow-md">
        
        <h1 class="text-3xl font-bold mb-2">{{ $note->title }}</h1>
        <p class="text-sm text-gray-500 mb-4">
            Oleh: {{ $note->user->name }} | Dibuat: {{ $note->created_at->format('d M Y') }}
        </p>

        <hr class="my-4">

        <div class="prose max-w-none">
            {!! $note->content !!}
        </div>

    </div>
</x-guest>