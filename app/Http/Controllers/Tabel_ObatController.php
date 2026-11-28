<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tabel_Obat;

class Tabel_ObatController extends Controller
{
    public function index(Request $request)
    {
        $query = Tabel_Obat::query();

        if ($request->cari) {
            $query->where(function ($sub) use ($request) {
                $sub->where('nama_obat', 'like', '%' . $request->cari . '%')
                    ->orWhere('kategori', 'like', '%' . $request->cari . '%')
                    ->orWhere('sediaan', 'like', '%' . $request->cari . '%')
                    ->orWhere('pabrikan', 'like', '%' . $request->cari . '%');
            });
        }

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        $obat = $query->orderByDesc('id', 'asc')->get();
        $total = Tabel_Obat::count();
        $kategoriList = Tabel_Obat::orderBy('kategori')->pluck('kategori')->unique();

        return view('obat.index', compact('obat', 'total', 'kategoriList'));
    }

    public function tambah()
    {
        return view('obat.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required',
            'kategori' => 'required',
            'sediaan' => 'required',
            'pabrikan' => 'required',
        ]);

        Tabel_Obat::create($request->all());

        return redirect()->route('tabel_obat.index')->with('success', 'Data obat berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $obat = Tabel_Obat::findOrFail($id);
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_obat' => 'required',
            'kategori' => 'required',
            'sediaan' => 'required',
            'pabrikan' => 'required',
        ]);

        $obat = Tabel_Obat::findOrFail($id);
        $obat->update($request->all());

        return redirect()->route('tabel_obat.index')->with('success', 'Data obat berhasil di-update!');
    }

    public function destroy($id)
    {
        $obat = Tabel_Obat::findOrFail($id);
        $obat->delete();

        return redirect()->route('tabel_obat.index')->with('success', 'Data obat berhasil dihapus!');
    }
}