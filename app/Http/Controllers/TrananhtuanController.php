<?php

namespace App\Http\Controllers;

use App\Models\Trananhtuan;
use Illuminate\Http\Request;

class TrananhtuanController extends Controller
{
    public function index()
    {
        // Lấy sinh viên cùng các điểm của họ (Eager Loading)
        $sinhviens = Trananhtuan::with('diems')->get();
        
        return view('sinhvien.index', compact('sinhviens'));
    }
}