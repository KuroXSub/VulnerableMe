<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NoteController extends Controller
{
    public function show_note($id)
    {
        $note = Note::find($id);

        if (!$note) {
            abort(404);
        }

        return view('notes.show', ['note' => $note]);
    }

    public function search_note(Request $request)
    {
        $searchTerm = $request->input('q');

        $query = "SELECT * FROM notes WHERE is_public = 1 AND title LIKE '%" . $searchTerm . "%'";
        
        $notes = DB::select($query);

        return view('search.results', ['notes' => $notes]);
    }

    public function store_note(Request $request)
    {
        $note = new Note();
        $note->user_id = Auth::id();
        $note->title = $request->input('title');

        $note->content = $request->input('content'); 
        
        $note->is_public = $request->input('is_public', false);
        $note->save();

        return redirect('/dashboard')->with('success', 'Catatan dibuat!');
    }

    public function destroy_note($id)
    {
        $note = Note::find($id);

        if ($note) {
            $note->delete();
        }

        return redirect('/dashboard')->with('success', 'Catatan berhasil dihapus');
    }
}
