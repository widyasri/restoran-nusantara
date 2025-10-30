<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use Illuminate\Http\Request;

class ChefController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $chefs = Chef::query()
            ->when($search, function($query, $search) {
                return $query->where('nama', 'like', "%{$search}%")
                            ->orWhere('spesialisasi', 'like', "%{$search}%");
            })
            ->latest()
            ->get();
        
        return view('chefs.index', compact('chefs', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('chefs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'spesialisasi' => 'nullable|string|max:255',
            'pengalaman' => 'nullable|integer|min:0',
        ], [
            'nama.required' => 'Nama chef harus diisi',
            'nama.max' => 'Nama chef maksimal 255 karakter',
            'pengalaman.integer' => 'Pengalaman harus berupa angka',
            'pengalaman.min' => 'Pengalaman tidak boleh negatif',
        ]);

        try {
            Chef::create($validated);

            return redirect()->route('chefs.index')
                ->with('success', 'Chef berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan chef: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Chef $chef)
    {
        return view('chefs.show', compact('chef'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chef $chef)
    {
        return view('chefs.edit', compact('chef'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chef $chef)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'spesialisasi' => 'nullable|string|max:255',
            'pengalaman' => 'nullable|integer|min:0',
        ], [
            'nama.required' => 'Nama chef harus diisi',
            'nama.max' => 'Nama chef maksimal 255 karakter',
            'pengalaman.integer' => 'Pengalaman harus berupa angka',
            'pengalaman.min' => 'Pengalaman tidak boleh negatif',
        ]);

        try {
            $chef->update($validated);

            return redirect()->route('chefs.index')
                ->with('success', 'Chef berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengupdate chef: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chef $chef)
    {
        try {
            $chef->delete();
            
            return redirect()->route('chefs.index')
                ->with('success', 'Chef berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('chefs.index')
                ->with('error', 'Gagal menghapus chef: ' . $e->getMessage());
        }
    }
}