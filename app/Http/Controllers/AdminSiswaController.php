<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminSiswaController extends Controller
{
    public function index()
    {
        $siswa = User::where('role', 'siswa')->get();

        return view('admin.pengaduan.siswa', compact('siswa'));
    }
}