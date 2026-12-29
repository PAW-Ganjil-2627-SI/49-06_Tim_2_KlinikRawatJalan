<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    // READ: tampilkan daftar pasien
    public function index()
    {
        $pasiens = Pasien::all();
        return view('pasien.index', compact('pasiens'));
    }

    // CREATE: tampilkan form
    public function create()
    {
        return view('pasien.create');
    }

    // CREATE: simpan ke database
    public function store(Request $request)
    {
        $request->validate([
            'nik'           => 'required|max:16',
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'no_hp'         => 'required|max:15',
            'email'         => 'required|max:100|email',
            'alamat'        => 'max:300',
        ], [
            'required' => 'Bagian ini wajib diisi.',
            'max'      => 'Maksimal :max karakter.',
            'date'     => 'Format tanggal tidak valid.',
            'email'    => 'Format email tidak valid.',
        ]);

        Pasien::create($request->except('_token'));

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan!');
    }

    // UPDATE: tampilkan form edit
    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        return view('pasien.edit', compact('pasien'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nik'           => 'required|max:16',
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'no_hp'         => 'required|max:15',
        ], [
            'required' => 'Bagian ini wajib diisi.',
            'max'      => 'Maksimal :max karakter.',
            'date'     => 'Format tanggal tidak valid.',
        ]);

        Pasien::findOrFail($id)->update($request->all());

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil diubah!');
    }

    // DELETE: hapus data
    public function destroy($id)
    {
        Pasien::findOrFail($id)->delete();

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus!');
    }
}
