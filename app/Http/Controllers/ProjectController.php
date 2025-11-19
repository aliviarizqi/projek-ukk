<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
   public function index()
    {
        $project = Project::all(); // ambil semua data dari tabel biodata
        return view('karya', compact('project')); // kirim ke view
    }

    public function create()
    {
        return view('tambah');
    }
    // Menyimpan data project ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_project' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            //'status' => 'required|string',
        ]);

        // Simpan ke database
        Project::create([
            'nama_project' => $request->nama_project,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
        ]);

        // Redirect kembali ke daftar project
        return redirect()->route('project.index')->with('success', 'Project berhasil ditambahkan!');
    }

     public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('edit-projek', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        // Update data berdasarkan input form
        $project->update([
            'nama_project' => $request->nama_project,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
        ]);

        return redirect()->route('project.index')->with('success', 'Project berhasil diperbarui!');
    }




        public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

       return redirect()->route('project.index')->with('success', 'Data berhasil dihapus');
    }

}
