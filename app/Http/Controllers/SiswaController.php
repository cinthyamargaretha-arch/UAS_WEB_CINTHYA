<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index() { return view('siswa.dashboard'); }

    public function lihatNilai() {
        $nilais = DB::table('nilai')
            ->join('tugas', 'nilai.tugas_id', '=', 'tugas.id')
            ->where('nilai.siswa_id', auth()->id())
            ->select('tugas.judul_tugas', 'nilai.skor')
            ->get();
            
        return view('siswa.nilai_index', compact('nilais'));
    }
}