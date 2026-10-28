<?php

namespace App\Http\Controllers;

use App\Models\Mesin;
use Illuminate\Http\Request;

class MesinController extends Controller
{
    //Menampilkan daftar mesin
    public function index()
    {
        $daftar = Mesin::all();
        return view('mesin.index', compact('daftar'));
    }

    //Tambah Data
    public function create()
    {
        return view('mesin.create');
    }

    //Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'merek' => 'required|string|max:100',
            'kapasitas' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);

        Mesin::create($request->all());

        return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil ditambahkan.');
    }

    //Edit Data
    public function edit($id)
    {
        $m = Mesin::findOrFail($id);
        return view('mesin.edit', compact('m'));
    }

    //Memperbarui data di database
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'merek' => 'required|string|max:100',
            'kapasitas' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);

        $m = Mesin::findOrFail($id);
        $m->update($request->all());

        return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil diperbarui.');
    }

    //Menghapus data dari database
    public function destroy($id)
    {
        $m = Mesin::findOrFail($id);
        $m->delete();

        return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil dihapus.');
    }
}