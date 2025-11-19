<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;
use App\Models\Project;
use App\Models\Sertifikat;

class UserViewController extends Controller
{
    public function index()
    {
        return view('user.index');
    }

   public function biodata()
   {
      $biodatas = Biodata::all();
      return view('user.biodata', compact('biodatas'));
   }


    public function karya()
    {
        $projects = Project::orderBy('created_at','desc')->get();
        return view('user.karya', compact('projects'));
    }

    public function prestasi()
{
    $sertifikat = Sertifikat::all(); 
    return view('user.prestasi', compact('sertifikat'));
}

}
