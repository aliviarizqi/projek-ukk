<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index(){
        return view('login');
    }
     public function bio(){
        return view('bio');
    }
     public function karya(){
        return view('karya');
    }
     public function keahlian(){
        return view('keahlian');
    }
     public function sertifikat(){
        return view('sertifikat');
    }
   public function pengalaman(){
    return view('pengalaman');
   }
   public function insert(){
    return view('insert');
   }

    private function getUsers() : array {
    return [
    [
        'username' => 'user',
        'password' => '$2y$12$9rnWbSe4/I..JU823UEi3uP4HOL6omgkSN4kY9YBGjRGin2xhjrMy',
        'name' => 'user'
    ],
    [
        'username' => 'admin',
        'password' => '$2y$12$7KDP6by2e98m2olQ6/fG/Oj9Y9ebCYs9PwdqlmasaxcRIv8oB0Zhm',
        'name' => 'Alivia Rizqi Ramadani'
    ],
    ];
   }

   // login untuk memproses login
public function login(Request $request) {
    $auth = $request->only('username','password');
    // mengambil nilai user dan password
    foreach($this->getUsers() as $user) {
        // cek user/password sesuai, lanjut ke
        if($user['username']== $auth['username']
          && Hash::check($auth['password'], $user['password'])
        ){
            Session::put('user', $user);
            return redirect()->route('dashboard');
        }
    }
    // pesan jika user/password salah
    return back()->withError(['error' => 'Username atau Password Salah!']);

}
public function dashboard() {
   $user = Session::get('user');
    return view('dashboard', compact('user'));
}



};
