<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::all();
        return view('admin.dashboard', ['users' => $users]);
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        
        $user->password = md5($request->password);
        
        $user->save();

        return redirect()->route('admin.dashboard')->with('success', 'User berhasil dibuat!');
    }

    public function showConfig()
    {
        $envPath = base_path('.env');

        if (File::exists($envPath)) {
            $envContent = File::get($envPath);
            return response($envContent, 200)
                      ->header('Content-Type', 'text/plain');
        }
        
        abort(404, 'file not found.');
    }

    public function fetchNote(Request $request)
    {
        $url = $request->input('url');

        if (!$url) {
            return "Masukkan parameter ?url=";
        }

        try {
            $content = file_get_contents($url);
            
            return "Konten dari URL '{$url}': <br><pre>" . htmlspecialchars($content) . "</pre>";

        } catch (\Exception $e) {
            return "Gagal mengambil URL: " ;
        }
    }

    public function handleUpload(Request $request)
    {
        $request->validate([
            'admin_file' => 'required|file'
        ]);

        $file = $request->file('admin_file');
        $fileName = $file->getClientOriginalName();
        
        $file->move(public_path('uploads'), $fileName);

        return redirect()->route('admin.dashboard')
            ->with('success', "File diupload ke /uploads/{$fileName}");
    }
}
