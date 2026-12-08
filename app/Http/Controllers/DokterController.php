<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    // READ: tampilkan daftar dokter (+ pencarian & filter)
    public function index(Request $request)
    {
        $query = Dokter::query();

        // kalau ada kata kunci pencarian
        if ($request->q) {
            $query->where(function ($sub) use ($request) {
                $sub->where('nama', 'like', '%' . $request->q . '%')
                    ->orWhere('sip', 'like', '%' . $request->q . '%')
                    ->orWhere('spesialisasi', 'like', '%' . $request->q . '%')
                    ->orWhere('kontak', 'like', '%' . $request->q . '%');
            });
        }

        // kalau ada filter spesialisasi
        if ($request->spesialisasi) {
            $query->where('spesialisasi', $request->spesialisasi);
        }

        $dokters = $query->orderBy('nama')->get();
        $total = Dokter::count();
        $spesialisasiList = Dokter::orderBy('spesialisasi')->pluck('spesialisasi')->unique();

        return view('dokter.index', compact('dokters', 'total', 'spesialisasiList'));
    }

    // CREATE: tampilkan form
    public function create()
    {
        return view('dokter.create');
    }

    // CREATE: simpan ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama'         => 'required|max:150',
            'sip'          => 'required|max:50|unique:dokter,sip',
            'spesialisasi' => 'required|max:100',
            'kontak'       => 'required|max:30',
        ], [
            'required' => 'Bagian ini wajib diisi.',
            'max'      => 'Maksimal :max karakter.',
            'unique'   => 'Nomor SIP sudah terdaftar.',
        ]);

        Dokter::create($request->all());

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    // UPDATE: tampilkan form edit
    public function edit($id)
    {
        $dokter = Dokter::findOrFail($id);
        return view('dokter.edit', compact('dokter'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'         => 'required|max:150',
            'sip'          => 'required|max:50|unique:dokter,sip,' . $id,
            'spesialisasi' => 'required|max:100',
            'kontak'       => 'required|max:30',
        ], [
            'required' => 'Bagian ini wajib diisi.',
            'max'      => 'Maksimal :max karakter.',
            'unique'   => 'Nomor SIP sudah terdaftar.',
        ]);

        Dokter::findOrFail($id)->update($request->all());

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil diubah.');
    }

    // DELETE: hapus data
    public function destroy($id)
    {
        Dokter::findOrFail($id)->delete();

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}