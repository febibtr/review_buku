<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('penulis')->get();
        return view('buku.index', compact('buku'));
    }

    public function show($isbn)
    {
        $buku = Buku::with(['penulis', 'reviews'])->where('isbn', $isbn)->firstOrFail();
        return view('buku.show', compact('buku'));
    }
}