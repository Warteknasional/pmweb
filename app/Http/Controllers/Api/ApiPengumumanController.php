<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class ApiPengumumanController extends Controller
{
    public function getPengumuman()
    {
        // Mengambil semua pengumuman dari database MySQL, diurutkan dari yang terbaru
        $pengumuman = Pengumuman::orderBy('created_at', 'desc')->get();

        // Mengembalikan data berupa JSON array langsung untuk dibaca Volley
        return response()->json($pengumuman, 200);
    }
}