<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\PengalamanController;
use App\Http\Controllers\UserViewController;

// Halaman utama (login)
Route::get('/', [AuthController::class, 'index'])->name('home');
Route::post('/login', [AuthController::class, 'login'])->name('login');


Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/bio', [BiodataController::class, 'index'])->name('biodata.index');
Route::get('/karya', [AuthController::class, 'karya'])->name('karya');
Route::get('/keahlian', [AuthController::class, 'keahlian'])->name('keahlian');
Route::get('/sertifikat', [AuthController::class, 'sertifikat'])->name('sertifikat');
Route::get('/pengalaman', [AuthController::class, 'pengalaman'])->name('pengalaman');
Route::get('/insert', [AuthController::class, 'insert'])->name('insert');

Route::resource('biodata', BiodataController::class);
Route::get('/biodata', [BiodataController::class, 'index'])->name('biodata.index');
Route::get('/insert', [BiodataController::class, 'insert'])->name('insert');
Route::get('/bio', [BiodataController::class, 'index'])->name('bio');
Route::get('/insert', [BiodataController::class, 'create'])->name('insert');
Route::post('/insert', [BiodataController::class, 'store'])->name('insert.store');
Route::get('/biodata/edit/{id}', [BiodataController::class, 'edit'])->name('biodata.edit');
Route::post('/biodata/update/{id}', [BiodataController::class, 'update'])->name('biodata.update');

Route::post('/biodata/store', [BiodataController::class, 'store'])->name('biodata.store');
Route::get('/biodata/edit/{id}', [BiodataController::class, 'edit'])->name('biodata.edit');
Route::put('/biodata/update/{id}', [BiodataController::class, 'update'])->name('biodata.update');
Route::get('/bio', [BiodataController::class, 'index'])->name('bio');
Route::delete('/biodata/{id}', [BiodataController::class, 'destroy'])->name('biodata.destroy');

Route::resource('project', ProjectController::class);
Route::get('/karya', [ProjectController::class, 'index'])->name('karya');
Route::get('/project/create', [ProjectController::class, 'create'])->name('project.create');
Route::post('/project', [ProjectController::class, 'store'])->name('project.store');
Route::get('/tambah', [ProjectController::class, 'create'])->name('tambah');
Route::post('/tambah', [ProjectController::class, 'store'])->name('tambah.store');
Route::get('/project/{id}/edit', [ProjectController::class, 'edit'])->name('project.edit');
Route::post('/project/{id}/update', [ProjectController::class, 'update'])->name('project.update');
Route::delete('/project/{id}', [ProjectController::class, 'destroy'])->name('project.destroy');


Route::get('/sertifikat', [SertifikatController::class, 'index'])->name('sertifikat');
Route::get('/sertifikat/create', [SertifikatController::class, 'create'])->name('sertifikat.create');
Route::get('/tambah-sertifikat', [SertifikatController::class, 'create'])->name('tambah-sertifikat');
Route::get('/tambah-sertifikat', [SertifikatController::class, 'store'])->name('tambah-sertifikat.store');
Route::post('/sertifikat', [SertifikatController::class, 'store'])->name('sertifikat.store');
Route::get('/sertifikat/edit/{id}', [SertifikatController::class, 'edit'])->name('sertifikat.edit');
Route::put('/sertifikat/{id}', [SertifikatController::class, 'update'])->name('sertifikat.update');
Route::delete('/sertifikat/{id}', [SertifikatController::class, 'destroy'])->name('sertifikat.destroy');


Route::get('/pengalaman', [PengalamanController::class, 'index'])->name('pengalaman');
Route::get('/pengalaman/create', [PengalamanController::class, 'create'])->name('pengalaman.create');
Route::post('/pengalaman/store', [PengalamanController::class, 'store'])->name('pengalaman.store');
Route::get('/pengalaman/edit/{id}', [PengalamanController::class, 'edit'])->name('pengalaman.edit');
Route::put('/pengalaman/update/{id}', [PengalamanController::class, 'update'])->name('pengalaman.update');
Route::delete('/pengalaman/delete/{id}', [PengalamanController::class, 'destroy'])->name('pengalaman.destroy');


Route::get('/user', [UserViewController::class,'index'])->name('user.home');
Route::get('/user/biodata', [UserViewController::class, 'userBiodata'])->name('user.biodata');
Route::get('/user/biodata', [UserViewController::class,'biodata'])->name('user.biodata');
Route::get('/user/karya', [UserViewController::class,'karya'])->name('user.karya');
Route::get('/user/prestasi', [UserViewController::class,'prestasi'])->name('user.prestasi');
