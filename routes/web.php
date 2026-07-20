<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/register',[AuthController::class,'showRegister'])->name('register');
Route::post('/register',[AuthController::class,'register'])->name('student.register');
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('student.login');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');
Route::get('/dashboard',[AuthController::class,'dashboard'])->middleware('auth')->name('dashboard');
Route::get('/admin/dashboard',[StudentController::class,'index'])->middleware('auth')->name('admin.dashboard');
Route::get('/admin/create',[StudentController::class,'create'])->name('create');
Route::post('/admin/create',[StudentController::class,'store'])->name('admin.create');
Route::get('/admin/pdf',[StudentController::class,'downloadPDF'])->name('admin.pdf');
Route::get('/admin/{id}',[StudentController::class,'edit'])->name('update');
Route::put('/admin/{id}/edit',[StudentController::class,'update'])->name('admin.update');
Route::delete('/admin/{id}',[StudentController::class,'destroy'])->name('delete');
