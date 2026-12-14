<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MonitoringController extends Controller
{
    /**
     * Menampilkan halaman pemantauan
     * kehadiran siswa untuk orang tua.
     */
    public function index(): View
    {
        return view('monitoring.index');
    }
}