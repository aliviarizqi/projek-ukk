<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sertifikat;

class SertifikatController extends Controller
{
    public function index()
    {
        $sertifikat = Sertifikat::all();
        return view('sertifikat', compact('sertifikat'));
    }

    public function create()
    {
        return view('tambah-sertifikat');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sertifikat' => 'required',
            'tahun' => 'required|integer',
            'penyelenggara' => 'required',
        ]);

        Sertifikat::create($request->all());
        return redirect()->route('sertifikat')->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $sertifikat = Sertifikat::findOrFail($id);
        return view('edit-sertifikat', compact('sertifikat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_sertifikat' => 'required',
            'tahun' => 'required|integer',
            'penyelenggara' => 'required',
        ]);

        $sertifikat = Sertifikat::findOrFail($id);
        $sertifikat->update($request->all());

        return redirect()->route('sertifikat')->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $sertifikat = Sertifikat::findOrFail($id);
        $sertifikat->delete();
        return redirect()->route('sertifikat')->with('success', 'Sertifikat berhasil dihapus.');
    }
}

