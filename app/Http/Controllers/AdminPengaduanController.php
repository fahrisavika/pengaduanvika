<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminPengaduanController extends Controller
{
    // ===============================
    // LIST DATA PENGADUAN
    // ===============================
    public function index()
    {
        $pengaduan = Pengaduan::with('user')
            ->latest() // sama dengan orderBy(created_at, desc)
            ->get();

        return view('admin.pengaduan.index', compact('pengaduan'));
    }

    // ===============================
    // DETAIL PENGADUAN
    // ===============================
    public function show($id)
    {
        $pengaduan = Pengaduan::with('user')->findOrFail($id);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    // ===============================
    // UPDATE STATUS & TANGGAPAN
    // ===============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,proses,selesai',
            'tanggapan_admin' => 'nullable|string'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->update([
            'status' => $request->status,
            'tanggapan_admin' => $request->tanggapan_admin
        ]);

        return redirect()
            ->route('admin.pengaduan.show', $id)
            ->with('success', 'Pengaduan berhasil diperbarui');
    }
}
