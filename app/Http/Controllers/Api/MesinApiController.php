<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mesin;
use Illuminate\Http\Request;

class MesinApiController extends Controller
{
    // 1. GET - Menampilkan semua data mesin
    public function index()
    {
        $mesin = Mesin::all();
        return response()->json([
            'status' => 'success',
            'message' => 'Daftar semua data mesin berhasil diambil',
            'data' => $mesin
        ], 200);
    }

    // 2. GET by ID - Menampilkan detail satu data mesin
    public function show($id)
    {
        $mesin = Mesin::find($id);

        if (!$mesin) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mesin tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail data mesin berhasil diambil',
            'data' => $mesin
        ], 200);
    }

    // 3. POST - Menambah data mesin baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'merek' => 'required|string|max:100',
            'kapasitas' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);

        $mesin = Mesin::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data mesin baru berhasil ditambahkan',
            'data' => $mesin
        ], 201);
    }

    // 4. PUT - Mengubah data mesin
    public function update(Request $request, $id)
    {
        $mesin = Mesin::find($id);

        if (!$mesin) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mesin tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'kode' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'merek' => 'required|string|max:100',
            'kapasitas' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);

        $mesin->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data mesin berhasil diperbarui',
            'data' => $mesin
        ], 200);
    }

    // 5. DELETE - Menghapus data mesin
    public function destroy($id)
    {
        $mesin = Mesin::find($id);

        if (!$mesin) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mesin tidak ditemukan'
            ], 404);
        }

        $mesin->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data mesin berhasil dihapus'
        ], 200);
    }
}