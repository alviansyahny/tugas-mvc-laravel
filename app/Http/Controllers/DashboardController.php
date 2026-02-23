<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DashboardData; // Memanggil model yang tadi kita buat

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil baris data pertama dari database
        $data = DashboardData::first();

        // Melempar variabel $data ke halaman view admin.index
        return view('admin.index', compact('data'));
    }
}