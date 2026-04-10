<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{
    /* =========================
     | HALAMAN SISWA
     ========================= */

    // tampilkan form aspirasi siswa
    public function index()
    {
        return view('siswa.aspirasi');
    }

    // simpan aspirasi ke database
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'required|string',
        ]);

        Aspirasi::create([
            'user_id'     => Auth::id(), // relasi ke user
            'kategori_id' => $request->kategori_id,
            'lokasi'      => $request->lokasi,
            'keterangan'  => $request->keterangan,
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Aspirasi berhasil dikirim');
    }

    /* =========================
     | HALAMAN ADMIN
     ========================= */

    // admin melihat semua aspirasi
    public function adminIndex()
    {
        $aspirasi = Aspirasi::latest()->get();
        return view('admin.aspirasi', compact('aspirasi'));
    }

    // admin update status aspirasi
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->status = $request->status;
        $aspirasi->save();

        return back()->with('success', 'Status aspirasi berhasil diperbarui');
    }
}