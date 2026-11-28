<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;

/**
 * CRUD MASTER (tanpa relasi): Data Obat
 */
class ObatController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->sort, ['nama_obat', 'stok', 'kadaluarsa', 'created_at'], true) ? $request->sort : 'nama_obat';
        $dir = $request->dir === 'desc' ? 'desc' : 'asc';

        $obat = Obat::query()
            ->when($request->q, fn ($q, $s) => $q->where('nama_obat', 'like', "%{$s}%"))
            ->when($request->satuan, fn ($q, $s) => $q->where('satuan', $s))
            ->when($request->kondisi === 'menipis', fn ($q) => $q->menipis())
            ->when($request->kondisi === 'kadaluarsa', fn ($q) => $q->hampirKadaluarsa(30))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        $satuanList = Obat::query()->distinct()->orderBy('satuan')->pluck('satuan');
        $ringkasan = [
            'total' => Obat::count(),
            'menipis' => Obat::menipis()->count(),
            'kadaluarsa' => Obat::hampirKadaluarsa(30)->count(),
            'total_stok' => (int) Obat::sum('stok'),
        ];

        return view('petugas.obat.index', compact('obat', 'satuanList', 'ringkasan', 'sort', 'dir'));
    }

    public function create()
    {
        return view('petugas.obat.form', ['obat' => new Obat]);
    }

    public function store(Request $request)
    {
        Obat::create($this->validated($request));

        return redirect()->route('petugas.obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('petugas.obat.form', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $obat->update($this->validated($request));

        return redirect()->route('petugas.obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->detailPemberian()->exists()) {
            return back()->with('error', "Obat {$obat->nama_obat} tidak dapat dihapus karena sudah tercatat dalam riwayat pemberian obat.");
        }

        $obat->delete();

        return redirect()->route('petugas.obat.index')->with('success', 'Obat berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_obat' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
            'kadaluarsa' => 'nullable|date',
        ]);
    }
}
