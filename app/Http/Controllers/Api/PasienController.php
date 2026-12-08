<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PasienResource;
use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        return PasienResource::collection(Pasien::all());
    }

    public function store(Request $request)
    {
        return new PasienResource(Pasien::create($request->validate($this->aturan())));
    }

    public function show(Pasien $pasien)
    {
        return new PasienResource($pasien);
    }

    public function update(Request $request, Pasien $pasien)
    {
        $pasien->update($request->validate($this->aturan()));
        return new PasienResource($pasien);
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return response()->noContent();
    }

    private function aturan(): array
    {
        return [
            'nik'           => 'required|max:16',
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'no_hp'         => 'required|max:15',
            'email'         => 'nullable|email|max:50',
            'alamat'        => 'nullable|max:255',
        ];
    }
}
