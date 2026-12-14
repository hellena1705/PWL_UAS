<?php

namespace App\Http\Controllers;

use App\Models\transaksi_peminjaman;
use Illuminate\Http\Request;

class TransaksiPeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksi_peminjaman = transaksi_peminjaman::all();
        return view('transaksi_peminjaman.index', compact('transaksi_peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('transaksi_peminjaman.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'required|int|max:50',
            'user_id' => 'required|int|max:100',
            'peralatan_id' => 'required|int|max:100',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after:tanggal_peminjaman',
            'status' => 'required|string|max:50',
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(transaksi_peminjaman $transaksi_peminjaman)
    {
        return view('transaksi_peminjaman.show', compact('transaksi_peminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(transaksi_peminjaman $transaksi_peminjaman)
    {
        return view('transaksi_peminjaman.edit', compact('transaksi_peminjaman'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, transaksi_peminjaman $transaksi_peminjaman)
    {
        $validatedData = $request->validate([
            'id' => 'required|int|max:50',
            'user_id' => 'required|int|max:100',
            'peralatan_id' => 'required|int|max:100',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after:tanggal_peminjaman',
            'status' => 'required|string|max:50',
        ]);

        $transaksi_peminjaman->update($validatedData);
        return redirect()->route('transaksi_peminjaman.index')->with('success', 'Transaksi peminjaman berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(transaksi_peminjaman $transaksi_peminjaman)
    {
        $transaksi_peminjaman->delete();
        return redirect()->route('transaksi_peminjaman.index')->with('success', 'Transaksi peminjaman berhasil dihapus');
    }
}
