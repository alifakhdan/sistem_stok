<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::latest()->get(); 
        return view('barang.index', compact('barang')); 
    }
    public function create()
    {
        return view('barang.create');
    }
    public function store(Request $request)
    {
        Barang::create($request->all());
        return redirect('/barang');
    }
}
