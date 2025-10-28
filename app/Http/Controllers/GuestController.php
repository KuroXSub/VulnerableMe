<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Note;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $recentNotes = Note::where('is_public', true)->latest()->take(10)->get(); 

        return view('welcome', ['notes' => $recentNotes]);
    }

    public function showNote($id)
    {
        $note = Note::where('is_public', true)->findOrFail($id); 

        return view('notes.show-guest', ['note' => $note]);
    }

    public function storeComment(Request $request, $noteId)
    {
        $note = Note::findOrFail($noteId);

        $comment = new Comment();
        $comment->note_id = $noteId;
        $comment->guest_name = $request->input('guest_name');
        $comment->body = $request->input('body');
        $comment->save();

        return redirect()->back()->with('success', 'Komentar ditambahkan!');
    }
}
