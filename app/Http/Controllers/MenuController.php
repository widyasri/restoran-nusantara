<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\KategoriMenu;
use App\Models\Chef;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');
        
        $menus = Menu::with(['kategoriMenu', 'chef'])
            ->when($search, function($query, $search) {
                return $query->where('nama_menu', 'like', "%{$search}%")
                            ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->when($kategori, function($query, $kategori) {
                return $query->where('kategori_menu_id', $kategori);
            })
            ->latest()
            ->get();
        
        $kategoris = KategoriMenu::all();
        
        return view('menus.index', compact('menus', 'search', 'kategori', 'kategoris'));
    }

    public function create()
    {
        $kategoris = KategoriMenu::all();
        $chefs = Chef::all();
        return view('menus.create', compact('kategoris', 'chefs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori_menu_id' => 'required|exists:kategori_menus,id',
            'chef_id' => 'nullable|exists:chefs,id',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'waktu_masak' => 'nullable|integer|min:0',
            'tingkat_pedas' => 'nullable|string|max:50',
            'tersedia' => 'boolean',
        ], [
            'nama_menu.required' => 'Nama menu harus diisi',
            'kategori_menu_id.required' => 'Kategori menu harus dipilih',
            'kategori_menu_id.exists' => 'Kategori menu tidak valid',
            'chef_id.exists' => 'Chef tidak valid',
            'harga.required' => 'Harga harus diisi',
            'harga.numeric' => 'Harga harus berupa angka',
            'harga.min' => 'Harga tidak boleh negatif',
        ]);

        $validated['tersedia'] = $request->has('tersedia') ? 1 : 0;

        try {
            Menu::create($validated);
            return redirect()->route('menus.index')
                ->with('success', 'Menu berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan menu: ' . $e->getMessage());
        }
    }

    public function show(Menu $menu)
    {
        $menu->load(['kategoriMenu', 'chef']);
        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        $kategoris = KategoriMenu::all();
        $chefs = Chef::all();
        return view('menus.edit', compact('menu', 'kategoris', 'chefs'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori_menu_id' => 'required|exists:kategori_menus,id',
            'chef_id' => 'nullable|exists:chefs,id',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'waktu_masak' => 'nullable|integer|min:0',
            'tingkat_pedas' => 'nullable|string|max:50',
            'tersedia' => 'boolean',
        ], [
            'nama_menu.required' => 'Nama menu harus diisi',
            'kategori_menu_id.required' => 'Kategori menu harus dipilih',
            'harga.required' => 'Harga harus diisi',
        ]);

        $validated['tersedia'] = $request->has('tersedia') ? 1 : 0;

        try {
            $menu->update($validated);
            return redirect()->route('menus.index')
                ->with('success', 'Menu berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengupdate menu: ' . $e->getMessage());
        }
    }

    public function destroy(Menu $menu)
    {
        try {
            $menu->delete();
            return redirect()->route('menus.index')
                ->with('success', 'Menu berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('menus.index')
                ->with('error', 'Gagal menghapus menu: ' . $e->getMessage());
        }
    }
}