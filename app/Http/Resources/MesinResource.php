<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MesinResource;
use App\Models\Mesin;
use Illuminate\Http\Request;

class MesinApiController extends Controller
{
    public function index()
    {
        return MesinResource::collection(Mesin::all());
    }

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

        return (new MesinResource($mesin))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Mesin $mesin)
    {
        return new MesinResource($mesin);
    }

    public function update(Request $request, Mesin $mesin)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'merek' => 'required|string|max:100',
            'kapasitas' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);

        $mesin->update($validated);

        return new MesinResource($mesin);
    }

    public function destroy(Mesin $mesin)
    {
        $mesin->delete();

        return response()->noContent();
    }
}