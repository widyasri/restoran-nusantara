<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use Illuminate\Http\Request;

class KategoriMenuController extends Controller
{
    // Index dengan PAGINATION
    public function index(Request $request)
    {
        $search = $request->get('search');

        $kategoris = KategoriMenu::when($search, function($query) use ($search) {
                return $query->where('nama_kategori', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('kategori_menus.index', compact('kategoris', 'search'));
    }

    // Form Tambah
    public function create()
    {
        return view('kategori_menus.create');
    }

    // Simpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:255',
        ]);

        KategoriMenu::create($request->all());

        return redirect()->route('kategori-menus.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Form Edit
public function edit($id)
{
    $kategori = KategoriMenu::findOrFail($id);
    return view('kategori_menus.edit', compact('kategori'));
}

    // Update Data
    public function update(Request $request, KategoriMenu $kategoriMenu)
    {
        $request->validate([
            'nama_kategori' => 'required|max:255',
        ]);

        $kategoriMenu->update($request->all());

        return redirect()->route('kategori-menus.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    // Hapus Data
    public function destroy(KategoriMenu $kategoriMenu)
    {
        $kategoriMenu->delete();

        return redirect()->route('kategori-menus.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
