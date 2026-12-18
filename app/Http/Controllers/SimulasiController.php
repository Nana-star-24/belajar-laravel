<?php

namespace App\Http\Controllers;

class SimulasiController extends Controller
{
    // Halaman "Simulasi": pintu masuk ke 3 simulasi (Topologi, Crimping, Perakitan PC)
    public function index()
    {
        return view('siswa.simulasi.hub');
    }
}
