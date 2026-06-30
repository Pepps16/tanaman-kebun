<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard',[
            'total' => Tanaman::count(),
            'hias' => Tanaman::where('jenis','Tanaman Hias')->count(),
            'buah' => Tanaman::where('jenis','Tanaman Buah')->count(),
            'sayur' => Tanaman::where('jenis','Tanaman Sayur')->count(),
            'obat' => Tanaman::where('jenis','Tanaman Obat')->count(),
        ]);
    }
}