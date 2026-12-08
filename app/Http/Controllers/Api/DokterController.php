<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DokterResource;
use App\Models\Dokter;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        return DokterResource::collection(Dokter::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        return new DokterResource(Dokter::create($data));
    }

    public function show(Dokter $dokter)
    {
        return new DokterResource($dokter);
    }

    public function update(Request $request, Dokter $dokter)
    {
        $data = $request->validate($this->aturan($dokter->id));
        $dokter->update($data);

        return new DokterResource($dokter);
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();

        return response()->noContent();
    }

    private function aturan($id = null): array
    {
        return [
            'nama'         => 'required|max:150',
            'sip'          => 'required|max:50|unique:dokter,sip' . ($id ? ',' . $id : ''),
            'spesialisasi' => 'required|max:100',
            'kontak'       => 'required|max:30',
        ];
    }
}