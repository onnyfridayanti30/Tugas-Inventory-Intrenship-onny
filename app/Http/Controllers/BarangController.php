<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request){
    $search = $request->input('search');
    $perPage = $request->input('per_page', 10);
    
    $barang = Barang::with('kategori')
        ->when($search, function ($query, $search) {
            return $query->where('nama_barang', 'like', "%{$search}%");
        })
        ->paginate($perPage);

    return view('barang.index', compact('barang', 'search', 'perPage'));
    }

    public function create()
    {
        $kategori = KategoriBarang::all();
        return view('barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:200',
            'kategori_id' => 'required|exists:kategori_barang,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategori = KategoriBarang::all();
        return view('barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:200',
            'kategori_id' => 'required|exists:kategori_barang,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
    public function trash(Request $request)
{
    $search = $request->input('search');
    $perPage = $request->input('per_page', 10);
    
    $barang = Barang::onlyTrashed()
        ->with('kategori')
        ->when($search, function ($query, $search) {
            return $query->where('nama_barang', 'like', "%{$search}%");
        })
        ->paginate($perPage);

    return view('barang.trash', compact('barang', 'search', 'perPage'));
}

public function restore($id)
{
    $barang = Barang::onlyTrashed()->findOrFail($id);
    $barang->restore();
    
    return redirect()->route('barang.trash')->with('success', 'Barang berhasil dipulihkan!');
}

public function forceDelete($id)
{
    $barang = Barang::onlyTrashed()->findOrFail($id);
    $barang->forceDelete();
    
    return redirect()->route('barang.trash')->with('success', 'Barang berhasil dihapus permanen!');
}
}