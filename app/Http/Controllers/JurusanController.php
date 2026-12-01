<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'       => 'required|unique:jurusans,kode',
            'nama'       => 'required|string|max:255',
            'jenjang'    => 'required|in:S1,S2,S3',
            'akreditasi' => 'nullable|in:Unggul,Baik Sekali,Baik,Belum Terakreditasi',
            'keterangan' => 'nullable|string',
        ]);

        Jurusan::create($validated);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.show', compact('jurusan'));
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $validated = $request->validate([
            'kode'       => 'required|unique:jurusans,kode,' . $id,
            'nama'       => 'required|string|max:255',
            'jenjang'    => 'required|in:S1,S2,S3',
            'akreditasi' => 'nullable|in:Unggul,Baik Sekali,Baik,Belum Terakreditasi',
            'keterangan' => 'nullable|string',
        ]);

        $jurusan->update($validated);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}