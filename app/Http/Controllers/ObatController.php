<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index() { 
        $obats = Obat::all(); 
        return view('petugas.obat.index', compact('obats')); 
    }
    
    public function create() { 
        return view('petugas.obat.create'); 
    }
    
    public function store(Request $request) {
        $request->validate([
            'nama_obat' => 'required', 
            'kategori' => 'required', 
            'stok' => 'required|integer'
        ]);
        
        Obat::create($request->all());
        
        // Ubah rute redirect ke petugas.obat.index
        return redirect()->route('petugas.obat.index')->with('success', 'Obat berhasil ditambah.');
    }
    
    public function edit(Obat $obat) { 
        return view('petugas.obat.edit', compact('obat')); 
    }
    
    public function update(Request $request, Obat $obat) {
        $request->validate([
            'nama_obat' => 'required', 
            'kategori' => 'required', 
            'stok' => 'required|integer'
        ]);
        
        $obat->update($request->all());
        
        // Ubah rute redirect ke petugas.obat.index
        return redirect()->route('petugas.obat.index')->with('success', 'Obat berhasil diupdate.');
    }
    
    public function destroy(Obat $obat) { 
        $obat->delete(); 
        
        // Ubah rute redirect ke petugas.obat.index
        return redirect()->route('petugas.obat.index')->with('success', 'Obat berhasil dihapus.'); 
    }
}