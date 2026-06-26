<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::latest()->get();

        $total = Pembayaran::count();
        $lunas = Pembayaran::where('status', 'Lunas')->count();
        $belumLunas = Pembayaran::where('status', 'Belum Lunas')->count();

        return view('pembayaran.index', compact(
            'pembayarans',
            'total',
            'lunas',
            'belumLunas'
        ));
    }

    public function create()
    {
        return view('pembayaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kk' => 'required',
            'rw' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
            'jumlah' => 'required',
            'status' => 'required',
        ]);

        Pembayaran::create($request->all());

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('pembayaran.edit', compact('pembayaran'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'nama_kk' => 'required',
            'rw' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
            'jumlah' => 'required',
            'status' => 'required',
        ]);

        $pembayaran->update($request->all());

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil diubah.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
    public function cekForm()
{
    return view('pembayaran.cek');
}

public function cekHasil(Request $request)
{
    $pembayaran = Pembayaran::where('nama_kk', $request->nama_kk)
        ->where('rw', $request->rw)
        ->where('bulan', $request->bulan)
        ->where('tahun', $request->tahun)
        ->first();

    return view('pembayaran.cek', compact('pembayaran'));
}
}