<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class KategoriBarangController extends Controller
{
    /**
     * Menampilkan daftar kategori (tidak termasuk yang dihapus)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);
        
        $kategori = KategoriBarang::query()
            ->withCount('barang') // Hitung jumlah barang
            ->when($search, function ($query, $search) {
                return $query->where('nama_kategori', 'like', "%{$search}%");
            })
            ->paginate($perPage);

        return view('kategori.index', compact('kategori', 'search', 'perPage'));
    }

    /**
     * Menampilkan form tambah kategori
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Menyimpan kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_barang,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);

        KategoriBarang::create($request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit kategori
     */
    public function edit(KategoriBarang $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Update data kategori
     */
    public function update(Request $request, KategoriBarang $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_barang,nama_kategori,' . $kategori->id,
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }

    /**
     * Soft delete kategori (pindah ke sampah)
     */
    public function destroy(KategoriBarang $kategori)
    {
        // Cek apakah kategori masih memiliki barang aktif
        $jumlahBarang = $kategori->barang()->count();
        
        if ($jumlahBarang > 0) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki ' . $jumlahBarang . ' barang. Hapus atau pindahkan barang terlebih dahulu!');
        }
        
        // Soft delete (pindah ke sampah)
        $kategori->delete();
        
        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dipindahkan ke sampah!');
    }

    /**
     * Menampilkan daftar kategori yang dihapus (Sampah)
     */
    public function trash(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);
        
        $kategori = KategoriBarang::onlyTrashed()
            ->withCount(['barang' => function($query) {
                // Hitung semua barang termasuk yang sudah dihapus
                $query->withTrashed();
            }])
            ->when($search, function ($query, $search) {
                return $query->where('nama_kategori', 'like', "%{$search}%");
            })
            ->paginate($perPage);

        return view('kategori.trash', compact('kategori', 'search', 'perPage'));
    }

    /**
     * Restore kategori dari sampah
     */
    public function restore($id)
    {
        $kategori = KategoriBarang::onlyTrashed()->findOrFail($id);
        $kategori->restore();
        
        return redirect()->route('kategori.trash')
            ->with('success', 'Kategori berhasil dipulihkan!');
    }

    /**
     * Hapus permanen kategori dari database
     */
    public function forceDelete($id)
    {
        $kategori = KategoriBarang::onlyTrashed()->findOrFail($id);
        
        // Cek apakah masih ada barang terkait (termasuk yang sudah dihapus)
        $jumlahBarang = $kategori->barang()->withTrashed()->count();
        
        if ($jumlahBarang > 0) {
            return redirect()->route('kategori.trash')
                ->with('error', 'Kategori tidak dapat dihapus permanen karena masih memiliki ' . $jumlahBarang . ' barang terkait (termasuk yang ada di sampah). Hapus barang-barang tersebut terlebih dahulu!');
        }
        
        // Hapus permanen
        $kategori->forceDelete();
        
        return redirect()->route('kategori.trash')
            ->with('success', 'Kategori berhasil dihapus permanen!');
    }
}