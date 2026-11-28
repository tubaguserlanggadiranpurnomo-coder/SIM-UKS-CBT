<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\DataP3k;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * FITUR KHUSUS PETUGAS UKS — Inventaris P3K & Alur Rujukan.
 * Route ini berada di bawah middleware role:admin,petugas sehingga
 * siswa biasa tidak dapat mengaksesnya (403).
 */
class P3kController extends Controller
{
    public function index(Request $request)
    {
        $items = DataP3k::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama_item', 'like', "%{$s}%")->orWhere('lokasi_simpan', 'like', "%{$s}%")))
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori', $k))
            ->when($request->status === 'habis', fn ($q) => $q->habis())
            ->when($request->status === 'kadaluarsa', fn ($q) => $q->kadaluarsaSoon())
            ->orderByRaw('CASE WHEN jumlah <= 0 THEN 0 ELSE 1 END')
            ->orderBy('kadaluarsa')
            ->paginate(12)
            ->withQueryString();

        $rekap = [
            'total' => DataP3k::count(),
            'habis' => DataP3k::habis()->count(),
            'kadaluarsa' => DataP3k::kadaluarsaSoon()->count(),
        ];

        return view('petugas.p3k.index', compact('items', 'rekap'));
    }

    public function create()
    {
        return view('petugas.p3k.form', ['item' => new DataP3k]);
    }

    public function store(Request $request)
    {
        DataP3k::create($this->validated($request));

        return redirect()->route('petugas.p3k.index')->with('success', 'Item P3K berhasil ditambahkan.');
    }

    public function edit(DataP3k $p3k)
    {
        return view('petugas.p3k.form', ['item' => $p3k]);
    }

    public function update(Request $request, DataP3k $p3k)
    {
        $p3k->update($this->validated($request));

        return redirect()->route('petugas.p3k.index')->with('success', 'Item P3K diperbarui.');
    }

    public function destroy(DataP3k $p3k)
    {
        $p3k->delete();

        return redirect()->route('petugas.p3k.index')->with('success', 'Item P3K dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_item' => 'required|string|max:120',
            'kategori' => ['required', Rule::in(DataP3k::KATEGORI)],
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
            'kadaluarsa' => 'nullable|date',
            'lokasi_simpan' => 'nullable|string|max:100',
            'alur_rujukan' => 'nullable|string|max:2000',
            'catatan' => 'nullable|string|max:1000',
        ]);
    }
}
