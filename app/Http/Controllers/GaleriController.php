<?php

namespace App\Http\Controllers;

use App\Models\Galeri;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::with('category')
            ->where('tampil', 'Ya')
            ->latest('tanggal')
            ->latest('id')
            ->paginate(24);

        return view('frontend.galeri', compact('galeris'));
    }
}
