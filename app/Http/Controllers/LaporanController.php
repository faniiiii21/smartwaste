<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::latest()->get();

        return view('laporan.index', compact('laporans'));
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
       $request->validate([
    'nama_pelapor' => 'required',
    'rw' => 'required',
    'lokasi' => 'required',
    'latitude' => 'nullable',
    'longitude' => 'nullable',
    'foto' => 'required|image|mimes:jpg,jpeg,png|max:5120',
]);

        $foto = $request->file('foto')->store('laporan', 'public');

       Laporan::create([
    'nama_pelapor' => $request->nama_pelapor,
    'rw' => $request->rw,
    'lokasi' => $request->lokasi,
    'latitude' => $request->latitude,
    'longitude' => $request->longitude,
    'keterangan' => $request->keterangan,
    'foto' => $foto,
    'status' => 'Menunggu',
]);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dikirim.');
    }
    public function edit(Laporan $laporan)
{
    return view('laporan.edit', compact('laporan'));
}

public function update(Request $request, Laporan $laporan)
{
    $request->validate([
        'status' => 'required',
    ]);

    $laporan->update([
        'status' => $request->status,
    ]);

    return redirect()->route('laporan.index')
        ->with('success', 'Status laporan berhasil diperbarui.');
}
}