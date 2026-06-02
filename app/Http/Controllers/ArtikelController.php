<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArtikelController extends Controller
{
    public function index()
    {
        // Fetch articles with pagination or all
        $artikels = Artikel::paginate(10);
        return view('pages.artikel', compact('artikels'));
    }

    public function show($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('pages.artikel_show', compact('artikel'));
    }
}
