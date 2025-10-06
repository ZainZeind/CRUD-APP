<?php

namespace App\Http\Controllers;

use App\Models\Dosen;

class DashboardController extends Controller
{
    public function index()
    {
        $data = Dosen::withCount('mataKuliahs')
            ->orderBy('mata_kuliahs_count','desc')
            ->get();

        $labels = $data->pluck('nama');
        $values = $data->pluck('mata_kuliahs_count');

        return view('dashboard.index', compact('labels','values'));
    }
}
