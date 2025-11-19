<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengalaman;

class PengalamanController extends Controller
{
    public function index()
    {
        $pengalaman = Pengalaman::all();
        return view('pengalaman', compact('pengalaman'));
    }

    public function create()
    {
        return view('tambah-pengalaman');
    }

    public function store(Request $request)
    {
       $request->validate([
         'tempat_magang' => 'required',
         'tanggal_mulai' => 'required',
         'tanggal_selesai' => 'required',
         'deskripsi' => 'required',
       ]);

      Pengalaman::create([
        'tempat_magang' => $request->tempat_magang,
        'tanggal_mulai' => $request->tanggal_mulai,
        'tanggal_selesai' => $request->tanggal_selesai,
        'deskripsi' => $request->deskripsi,
     ]);

      return redirect()->route('pengalaman')->with('success', 'Data pengalaman berhasil disimpan!');
   }



    public function edit($id)
{
    $pengalaman = Pengalaman::findOrFail($id);
    return view('edit-pengalaman', compact('pengalaman'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'tempat_magang' => 'required',
        'tanggal_mulai' => 'required',
        'tanggal_selesai' => 'required',
        'deskripsi' => 'required',
    ]);

    $pengalaman = Pengalaman::findOrFail($id);
    $pengalaman->update([
        'tempat_magang' => $request->tempat_magang,
        'tanggal_mulai' => $request->tanggal_mulai,
        'tanggal_selesai' => $request->tanggal_selesai,
        'deskripsi' => $request->deskripsi,
    ]);

    return redirect()->route('pengalaman')->with('success', 'Data pengalaman berhasil diperbarui!');
}

    public function destroy($id)
    {
        $pengalaman = Pengalaman::findOrFail($id);
        $pengalaman->delete();

        return redirect()->route('pengalaman')->with('success', 'Data pengalaman berhasil dihapus.');
    }
}
