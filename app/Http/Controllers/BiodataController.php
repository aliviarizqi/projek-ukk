<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;

class BiodataController extends Controller
{
      public function index()
    {
        $biodata = Biodata::all(); // ambil semua data dari tabel biodata
        return view('bio', compact('biodata')); // kirim ke view
    }

    public function insert()
    {
        return view('insert');
    }
    public function create()
    {
        return view('insert');
    }
    public function store(Request $request)
    {
    $request->validate([
        'nama' => 'required',
        'nis' => 'required',
        'jurusan' => 'required',
        'email' => 'required|email',
        'no_hp' => 'required',
    ]);

    Biodata::create([
        'nama' => $request->nama,
        'nis' => $request->nis,
        'jurusan' => $request->jurusan,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
    ]);

    return redirect()->route('bio')->with('success', 'Data berhasil ditambahkan!');
    }

    


    public function edit($id)
    {
        $biodata = Biodata::findOrFail($id);
        return view('edit', compact('biodata'));
    }

    public function update(Request $request, $id)
    {
        $biodata = Biodata::findOrFail($id);
        $biodata->update($request->all());
        return redirect()->route('biodata.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
{
    $biodata = Biodata::findOrFail($id);
    $biodata->delete();

    return redirect()->route('biodata.index')->with('success', 'Data berhasil dihapus');
}

}
