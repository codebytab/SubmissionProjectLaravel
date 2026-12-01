<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    
    public function index() //nampilkan data
    {
        $barangs = Barang::latest()->get();
        return view('barang.index', compact('barangs'));
    }

    
    public function create() //buat input data
    {
        return view('barang.create');
    }

    public function store(Request $request) //nyimpen data
    {
        
        $request->validate([
            'kode_barang'     => 'required|unique:barangs,kode_barang',
            'nama_barang'     => 'required',
            'kategori_barang' => 'required',
            'status'          => 'required',
        ]);

        
        Barang::create($request->all());

        return redirect()->route('barang.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }
}