<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function dashboard()
    {
        $totalPendapatan = Transaksi::sum('total_harga');
        $pendapatanSelesai = Transaksi::where('status_pengerjaan', 'Selesai')->sum('total_harga');
        $jumlahProses = Transaksi::where('status_pengerjaan', 'Proses')->count();
        $jumlahSelesai = Transaksi::where('status_pengerjaan', 'Selesai')->count();
        $totalTransaksi = $jumlahProses + $jumlahSelesai;
        $jumlahLayanan = Layanan::count();
        $transaksiTerbaru = Transaksi::with('layanan')->latest()->take(5)->get();
        $antreanProses = Transaksi::with('layanan')
            ->where('status_pengerjaan', 'Proses')
            ->latest()
            ->take(8)
            ->get();
        $rekapLayanan = Layanan::withCount('transaksis')
            ->withSum('transaksis', 'total_harga')
            ->orderBy('harga_per_kg')
            ->get();

        return view('dashboard', compact(
            'totalPendapatan',
            'pendapatanSelesai',
            'jumlahProses',
            'jumlahSelesai',
            'totalTransaksi',
            'jumlahLayanan',
            'transaksiTerbaru',
            'antreanProses',
            'rekapLayanan'
        ));
    }

    public function index(Request $request)
    {
        $query = Transaksi::with('layanan')->latest();

        if ($request->filled('status')) {
            $query->where('status_pengerjaan', $request->status);
        }

        if ($request->filled('layanan_id')) {
            $query->where('layanan_id', $request->layanan_id);
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('created_at', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('created_at', '<=', $request->sampai_tanggal);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_pelanggan', 'like', '%' . $request->search . '%')
                    ->orWhere('no_hp', 'like', '%' . $request->search . '%');
            });
        }

        $transaksis = $query->get();
        $totalOmzet = $transaksis->sum('total_harga');
        $omzetSelesai = $transaksis->where('status_pengerjaan', 'Selesai')->sum('total_harga');
        $totalBerat = $transaksis->sum('berat_kg');
        $jumlahProses = $transaksis->where('status_pengerjaan', 'Proses')->count();
        $jumlahSelesai = $transaksis->where('status_pengerjaan', 'Selesai')->count();
        $layanans = Layanan::orderBy('harga_per_kg')->get();

        return view('transaksi.index', compact(
            'transaksis',
            'totalOmzet',
            'omzetSelesai',
            'totalBerat',
            'jumlahProses',
            'jumlahSelesai',
            'layanans'
        ));
    }

    public function create()
    {
        $layanans = Layanan::orderBy('harga_per_kg')->get();
        return view('transaksi.create', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'layanan_id'     => 'required|exists:layanans,id',
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp'          => 'required|string|max:20',
            'berat_kg'       => 'required|numeric|min:0.5',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $totalHarga = (int) round($request->berat_kg * $layanan->harga_per_kg);

        Transaksi::create([
            'layanan_id'        => $layanan->id,
            'nama_pelanggan'    => $request->nama_pelanggan,
            'no_hp'             => $request->no_hp,
            'berat_kg'          => $request->berat_kg,
            'total_harga'       => $totalHarga,
            'status_pengerjaan' => 'Proses',
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function selesai(Transaksi $transaksi)
    {
        $transaksi->update(['status_pengerjaan' => 'Selesai']);

        return back()->with('success', 'Status laundry berhasil diubah menjadi Selesai.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
