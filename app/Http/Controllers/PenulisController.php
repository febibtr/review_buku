<?php

namespace App\Http\Controllers;

use App\Models\Penulis;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    public function show($id)
    {
        $penulis = Penulis::with('buku')->where('id', $id)->firstOrFail();
        return view('penulis.show', compact('penulis'));
    }
}
