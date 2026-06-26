<?php

namespace App\Http\Controllers;

use App\Models\TempatSampah;
use Illuminate\Http\Request;

class TempatSampahController extends Controller
{
    public function __construct()
    {
        if (!session('admin_login')) {
            redirect()->route('login')->send();
        }
    }

    public function index()
    {
        $tempatSampahs = TempatSampah::latest()->get();

        $total = TempatSampah::count();

        $penuh = TempatSampah::where('status', 'Penuh')->count();

        $kosong = TempatSampah::where('status', 'Kosong')->count();

        return view('tempat_sampah.index', compact(
            'tempatSampahs',
            'total',
            'penuh',
            'kosong'
        ));
    }
    public function create()
    {
        return view('tempat_sampah.create');
    }

    public function store(Request $request)
    {
         $request->validate([
        'lokasi' => 'required',
        'rw' => 'required',
        'status' => 'required',
    ]);

    $jumlahTempatSampah = TempatSampah::where('rw', $request->rw)->count();

    if ($jumlahTempatSampah >= 5) {
        return redirect()
            ->back()
            ->with('error', 'Maksimal 5 tempat sampah untuk setiap RW.');
    }

    TempatSampah::create($request->all());

    return redirect()
        ->route('tempat-sampah.index')
        ->with('success', 'Data tempat sampah berhasil ditambahkan.');
    }

    public function edit(TempatSampah $tempatSampah)
    {
        return view('tempat_sampah.edit', compact('tempatSampah'));
    }

    public function update(Request $request, TempatSampah $tempatSampah)
    {
       $request->validate([
        'lokasi' => 'required',
        'rw' => 'required',
        'status' => 'required',
    ]);

    $tempatSampah->update($request->all());

    return redirect()
        ->route('tempat-sampah.index')
        ->with('success', 'Data tempat sampah berhasil diubah.');
    }

    public function destroy(TempatSampah $tempatSampah)
    {
        $tempatSampah->delete();

        return redirect()->route('tempat-sampah.index')->with('success', 'Data tempat sampah berhasil dihapus.');
    }
}
