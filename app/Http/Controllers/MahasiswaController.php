<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //
    public function index()
    {
        $mahasiswa = [
            'nim' => '251011700205',
            'nama' => 'Muhammad Yafi Anargya',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email' => 'yafi157@gmail.com',
            'status' => 'Aktif',
        ];
        return view('page.profile', compact('mahasiswa'));
    }
}
