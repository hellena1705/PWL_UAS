<?php

namespace App\Http\Controllers;

use App\Models\peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peralatan = peralatan::all();
        return view('peralatan.index', compact('peralatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peralatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kode_alat' => 'required|string|max:50',
            'nama_alat' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:50',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(peralatan $peralatan)
    {
        return view('peralatan.show', compact('peralatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, peralatan $peralatan)
    {
        $validatedData = $request->validate([
            'kode_alat' => 'required|string|max:50',
            'nama_alat' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string|max:50',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(peralatan $peralatan)
    {
        $peralatan->delete();
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil dihapus');
    }
}
