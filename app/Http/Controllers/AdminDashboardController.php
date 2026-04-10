<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $total = Pengaduan::count();
        $menunggu = Pengaduan::where('status', 'Menunggu')->count();
        $diproses = Pengaduan::where('status', 'Diproses')->count();
        $selesai = Pengaduan::where('status', 'Selesai')->count();

        return view('admin.pengaduan.dashboard', compact(
            'total',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }
}