<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index() { return view('guru.dashboard'); }
    
    public function createMateri() {
        // Ambil mapel dummy atau mapel yang diampu guru ini
        $mapels = DB::table('mata_pelajaran')->get(); 
        return view('guru.create_materi', compact('mapels'));
    }

    public function storeMateri(Request $request) {
        $request->validate(['judul' => 'required', 'konten' => 'required']);
        
        DB::table('materi')->insert([
            'mapel_id' => $request->mapel_id ?? 1, // fallback dummy id jika kosong
            'judul' => $request->judul,
            'konten' => $request->konten,
            'created_at' => now(), 'updated_at' => now()
        ]);

        return redirect()->route('guru.dashboard')->with('success', 'Materi berhasil dibuat!');
    }
}