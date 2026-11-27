<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::withCount('transaksis')
            ->withSum('transaksis', 'total_harga')
            ->orderBy('harga_per_kg')
            ->get();

        return view('layanan.index', compact('layanans'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Khusus Admin');
        }

        return view('layanan.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Khusus Admin');
        }

        $validated = $request->validate([
            'nama_layanan'   => 'required|string|max:100',
            'harga_per_kg'   => 'required|integer|min:1000',
            'estimasi_waktu' => 'required|string|max:50',
        ]);

        Layanan::create($validated);

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Khusus Admin');
        }

        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Khusus Admin');
        }

        $validated = $request->validate([
            'nama_layanan'   => 'required|string|max:100',
            'harga_per_kg'   => 'required|integer|min:1000',
            'estimasi_waktu' => 'required|string|max:50',
        ]);

        $layanan->update($validated);

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Khusus Admin');
        }

        if ($layanan->transaksis()->exists()) {
            return back()->with('error', 'Layanan tidak bisa dihapus karena masih dipakai di transaksi.');
        }

        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
