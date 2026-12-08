<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RuangResource;
use App\Models\Ruang;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function index()
    {
        return RuangResource::collection(Ruang::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        return new RuangResource(Ruang::create($data));
    }

    public function show(Ruang $ruang)
    {
        return new RuangResource($ruang);
    }

    public function update(Request $request, Ruang $ruang)
    {
        $ruang->update($request->validate($this->aturan()));
        return new RuangResource($ruang);
    }

    public function destroy(Ruang $ruang)
    {
        $ruang->delete();
        return response()->noContent();
    }

    private function aturan(): array
    {
        return [
            'nama_ruang' => 'required|max:50',
            'jenis_poli' => 'required|in:Gigi,Umum',
            'gedung'     => 'required|max:20',
            'lantai'     => 'required|integer|min:1',
            'kapasitas'  => 'required|max:50',
        ];
    }
}