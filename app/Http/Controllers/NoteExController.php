<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NoteExController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | BAGIAN 1: MENAMPILKAN SATU CATATAN (VIEW SINGLE NOTE)
    |
    | Skenario: User ingin melihat detail dari satu catatan miliknya.
    | URL: /notes/show/{id}
    |--------------------------------------------------------------------------
    */

    /**
     * ✅ AMAN: Menampilkan satu catatan.
     *
     * Cara ini aman dari Broken Access Control KARENA:
     * 1. Kita mengambil user yang sedang login (Auth::user()).
     * 2. Kita mencari catatan HANYA dari relasi 'notes()' milik user tsb.
     * 3. Laravel otomatis menambahkan "WHERE user_id = [id_user_login]".
     * 4. findOrFail() akan otomatis memberi error 404 jika note ID tidak ada
     * ATAU jika note itu bukan milik user yang login.
     */
    public function show_secure(Note $note)
    {
        // Ini adalah cara paling modern dan aman di Laravel
        // Fitur "Route Model Binding" ini akan otomatis melakukan:
        // 1. $note = Note::findOrFail($id_from_url);
        //
        // TAPI, ini belum aman dari Broken Access Control.
        // Untuk membuatnya aman, kita perlu "authorize"
        
        $this->authorize('view', $note); // Memerlukan Policy
        
        // --- Cara Manual (Tanpa Policy) yang Sama Amannya ---
        // $user = Auth::user();
        // $note = $user->notes()->findOrFail($id_from_url);

        return view('notes.show', ['note' => $note]);
    }

    /**
     * 🛑 RENTAN: Broken Access Control (IDOR)
     *
     * Cara ini rentan KARENA:
     * 1. Kita mengambil ID langsung dari URL.
     * 2. Kita mencari di tabel 'notes' HANYA berdasarkan 'id'.
     * 3. KITA TIDAK PERNAH MEMERIKSA 'user_id' dari catatan yang ditemukan.
     *
     * Akibatnya: User A (ID: 1) bisa melihat catatan pribadi User B (ID: 2)
     * hanya dengan menebak URL: /notes/vulnerable-bac/5
     */
    public function show_vulnerable_broken_access($id)
    {
        // RENTAN: Tidak ada pengecekan user_id
        $note = Note::find($id);

        if (!$note) {
            abort(404);
        }

        // Langsung tampilkan, tidak peduli siapa pemiliknya
        return view('notes.show', ['note' => $note]);
    }


    /*
    |--------------------------------------------------------------------------
    | BAGIAN 2: PENCARIAN CATATAN (SEARCH NOTES)
    |
    | Skenario: User mencari catatan publik berdasarkan judul.
    | URL: /search?q=...
    |--------------------------------------------------------------------------
    */

    /**
     * ✅ AMAN: Pencarian catatan.
     *
     * Cara ini aman dari SQL Injection KARENA:
     * 1. Kita menggunakan Eloquent Query Builder (Note::where(...)).
     * 2. Laravel menggunakan "Parameter Binding" (Prepared Statements).
     * 3. Input dari user ($searchTerm) diperlakukan sebagai DATA,
     * bukan sebagai bagian dari PERINTAH SQL.
     */
    public function search_secure(Request $request)
    {
        $searchTerm = $request->input('q');

        // AMAN: Menggunakan Query Builder
        $notes = Note::where('is_public', true)
            ->where('title', 'LIKE', '%' . $searchTerm . '%')
            ->get();

        return view('search.results', ['notes' => $notes]);
    }

    /**
     * 🛑 RENTAN: SQL Injection (SQLi)
     *
     * Cara ini rentan KARENA:
     * 1. Kita menggunakan query mentah (DB::select).
     * 2. Kita menggabungkan string input user ($searchTerm) langsung
     * ke dalam string query SQL.
     *
     * Akibatnya: Penyerang bisa memasukkan perintah SQL.
     * Contoh payload di URL: /search/vulnerable-sqli?q=' OR 1=1 --
     *
     * Query akan menjadi:
     * "SELECT * FROM notes WHERE is_public = 1 AND title LIKE '%' OR 1=1 --%'"
     *
     * Ini akan mengembalikan SEMUA catatan, termasuk yang TIDAK PUBLIK.
     */
    public function search_vulnerable_sql_injection(Request $request)
    {
        $searchTerm = $request->input('q');

        // RENTAN: String concatenation ke dalam raw query
        $query = "SELECT * FROM notes WHERE is_public = 1 AND title LIKE '%" . $searchTerm . "%'";
        
        $notes = DB::select($query);

        return view('search.results', ['notes' => $notes]);
    }


    /*
    |--------------------------------------------------------------------------
    | BAGIAN 3: MENYIMPAN CATATAN (STORE NOTE)
    |
    | Skenario: User yang login menyimpan catatan baru.
    | URL: POST /notes/store
    |--------------------------------------------------------------------------
    */

    /**
     * ✅ AMAN: Menyimpan catatan baru.
     *
     * Cara ini aman KARENA:
     * 1. Kita mengambil user yang sedang login (Auth::user()).
     * 2. Kita menggunakan relasi 'notes()' untuk membuat catatan baru.
     * 3. Eloquent secara otomatis mengisi 'user_id' dengan ID user
     * yang sedang login.
     * 4. Kita menggunakan 'validate' untuk membersihkan input.
     */
    public function store_secure(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_public' => 'boolean'
        ]);
        
        // AMAN: 'user_id' diisi otomatis oleh relasi
        Auth::user()->notes()->create($validated);

        return redirect('/dashboard')->with('success', 'Catatan aman dibuat!');
    }


    /**
     * 🛑 RENTAN: Cross-Site Scripting (Stored XSS)
     *
     * Kerentanan ini memiliki dua bagian:
     * 1. KONTROLER: Gagal membersihkan (sanitize) input HTML dari user.
     * 2. VIEW: Menampilkan data mentah menggunakan {!! ... !!} (lihat view).
     *
     * Kita simulasikan di sini dengan TIDAK menggunakan validasi
     * atau sanitasi apa pun.
     */
    public function store_vulnerable_xss(Request $request)
    {
        // RENTAN: Tidak ada validasi atau sanitasi
        $note = new Note();
        $note->user_id = Auth::id();
        $note->title = $request->input('title');
        
        // Input berbahaya (misal: <script>alert(1)</script>)
        // disimpan apa adanya ke database.
        $note->content = $request->input('content'); 
        
        $note->is_public = $request->input('is_public', false);
        $note->save();

        return redirect('/dashboard')->with('success', 'Catatan rentan dibuat!');
    }


    /*
    |--------------------------------------------------------------------------
    | BAGIAN 4: MENGHAPUS CATATAN (DELETE NOTE)
    |
    | Skenario: User menghapus catatannya sendiri.
    |--------------------------------------------------------------------------
    */

    /**
     * ✅ AMAN: Menghapus catatan.
     *
     * Cara ini aman KARENA:
     * 1. Rute ini akan dilindungi oleh Middleware 'VerifyCsrfToken'
     * Laravel secara default.
     * 2. Kita menggunakan authorize() (memerlukan Policy) atau pengecekan
     * manual untuk memastikan user hanya bisa menghapus miliknya.
     */
    public function destroy_secure(Note $note)
    {
        // Pastikan user hanya bisa menghapus catatan miliknya
        // $this->authorize('delete', $note); // Cara 1: Pakai Policy
        
        // Cara 2: Pengecekan Manual
        if ($note->user_id !== Auth::id()) {
            abort(403, 'ANDA TIDAK PUNYA HAK AKSES');
        }

        $note->delete();
        return redirect('/dashboard')->with('success', 'Catatan berhasil dihapus (Aman)');
    }

    /**
     * 🛑 RENTAN: Broken Access Control + Potensi CSRF
     *
     * Kerentanan ini memiliki DUA masalah:
     * 1. [Broken Access Control] Sama seperti 'show_vulnerable_broken_access',
     * kode ini tidak mengecek kepemilikan. User A bisa menghapus
     * catatan User B jika tahu ID-nya.
     * 2. [CSRF] Jika rute ini kita kecualikan dari proteksi CSRF
     * (di file middleware), penyerang bisa membuat website jebakan
     * dengan gambar <img src="http://web-rentan.test/notes/vulnerable-delete/5">
     * yang akan menghapus catatan ID 5.
     */
    public function destroy_vulnerable_csrf_bac($id)
    {
        // RENTAN 1: Tidak cek kepemilikan (Broken Access Control)
        $note = Note::find($id);

        if ($note) {
            $note->delete();
        }

        // RENTAN 2: Rute ini akan kita matikan proteksi CSRF-nya
        return redirect('/dashboard')->with('success', 'Catatan berhasil dihapus (Rentan)');
    }
}
