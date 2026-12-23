<?php

namespace App\Http\Controllers;

use App\Models\LaporanKendala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = LaporanKendala::where('user_id', Auth::id())->latest()->get();
        return view('laporan.user', compact('laporan'));
    }
}
