<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use App\Models\AlatMedis;
use App\Models\Dokter;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin,petugas')->except(['destroyRuang', 'destroyAlat']);
        $this->middleware('role:admin')->only(['destroyRuang', 'destroyAlat']);
    }

    public function index(Request $request)
    {
        $dokterId = $request->query('dokter_id');

        $daftar = Ruang::with('dokterKepala')
            ->when($dokterId, fn ($query) => $query->where('dokter_kepala_id', $dokterId))
            ->get();
        $dokters = Dokter::orderBy('nama')->get();

        return view('ruang-index', compact('daftar', 'dokters', 'dokterId'));
    }

    public function createRuang()
    {
        $dokters = Dokter::orderBy('nama')->get();
        return view('ruang-create', compact('dokters'));
    }

    public function storeRuang(Request $request)
    {
        $data = $request->validate($this->aturan());

        Ruang::create($data);
        return redirect()->route('ruang.index')->with('success', 'Ruang berhasil ditambahkan.');
    }

    public function editRuang($id)
    {
        $ruang = Ruang::findOrFail($id);
        $dokters = Dokter::orderBy('nama')->get();
        return view('ruang-edit', compact('ruang', 'dokters'));
    }

    public function updateRuang(Request $request, $id)
    {
        $data = $request->validate($this->aturan());

        Ruang::findOrFail($id)->update($data);
        return redirect()->route('ruang.index')->with('success', 'Ruang berhasil diubah.');
    }

    public function destroyRuang($id)
    {
        Ruang::destroy($id);
        return redirect()->route('ruang.index')->with('success', 'Ruang berhasil dihapus.');
    }

    public function show($id)
    {
        $ruang = Ruang::with(['alatMedis', 'dokterKepala'])->findOrFail($id);
        return view('ruang-detail', compact('ruang'));
    }

    public function storeAlat(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:Baik,Perlu Perawatan,Rusak',
            'tahun_pengadaan' => 'required|integer|min:1990|max:' . date('Y'),
        ]);

        AlatMedis::create([
            'ruang_id' => $id,
            'nama_alat' => $request->nama_alat,
            'jumlah' => $request->jumlah,
            'kondisi' => $request->kondisi,
            'tahun_pengadaan' => $request->tahun_pengadaan,
        ]);

        return redirect()->route('ruang.show', $id)->with('success', 'Alat medis berhasil ditambahkan.');
    }

    public function destroyAlat($id)
    {
        $alat = AlatMedis::findOrFail($id);
        $ruangId = $alat->ruang_id;
        $alat->delete();

        return redirect()->route('ruang.show', $ruangId)->with('success', 'Alat medis berhasil dihapus.');
    }

    private function aturan(): array
    {
        return [
            'dokter_kepala_id' => 'nullable|exists:dokter,id',
            'nama_ruang' => 'required',
            'jenis_poli' => 'required|in:Gigi,Umum',
            'gedung' => 'required',
            'lantai' => 'required|integer|min:1',
            'kapasitas' => 'required',
        ];
    }
}