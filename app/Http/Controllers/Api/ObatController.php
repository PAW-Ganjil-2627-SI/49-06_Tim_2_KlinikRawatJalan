<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ObatResource;
use App\Models\Tabel_Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ObatController extends Controller
{
    public function index()
    {
        return ObatResource::collection(Tabel_Obat::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_obat' => 'required|max:100',
            'kategori'  => 'required|max:100',
            'sediaan'   => 'required|max:100',
            'pabrikan'  => 'required|max:100',
        ]);

        return new ObatResource(Tabel_Obat::create($data));
    }

    public function show(Tabel_Obat $obat)
    {
        return new ObatResource($obat);
    }

    public function update(Request $request, Tabel_Obat $obat)
    {
        Gate::authorize('update', $obat);

        $data = $request->validate([
            'nama_obat' => 'required|max:100',
            'kategori'  => 'required|max:100',
            'sediaan'   => 'required|max:100',
            'pabrikan'  => 'required|max:100',
        ]);

        $obat->update($data);
        return new ObatResource($obat);
    }

    public function destroy(Tabel_Obat $obat)
    {
        Gate::authorize('delete', $obat);
        
        $obat->delete();
        return response()->noContent();
    }
}