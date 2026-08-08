<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index() 
    { 
        return view('siswa.index'); 
    } 

    // menampilkan halaman status
    public function cekStatus(Request $request)
    {
        $riwayat = Peminjaman::where('nis', $request->nis)->orderBy('created_at', 'desc')->get();
        return view('siswa.status', compact('riwayat', 'request'));
    
    }

    // memproses data yang disubmit siswa
    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'nis' => 'required',
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'judul_buku' => 'required',
            'foto_buku' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'foto_kartu' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // upload gambar
        $path_buku= $request->file('foto_buku')->store('uploads', 'public');
        $path_kartu= $request->file('foto_kartu')->store('uploads', 'public');

        // simpan ke database
        Peminjaman::create([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'judul_buku' => $request->judul_buku,
            'foto_buku' => $path_buku,
            'foto_kartu' => $path_kartu,
            
        ]);

        return redirect('/')->with('success', 'Pengajuan berhasil dikirim, silakan cek status berkala menggunakan NIS anda.');
    }
}