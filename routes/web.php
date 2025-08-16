<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// routes/web.php

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/home', function () {
    $user = Auth::user();
    return view('index', compact('user'));
})->middleware('auth');

Route::post('/students/add', [StudentController::class,'adddata'])->middleware('auth');


// routes/web.php
Route::get('/dashboard', [StudentController::class, 'fetch'])->name('dashboard');
Route::get('/dashboard/filter', [AuthController::class, 'filter'])->name('dashboard.filter');



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/dashboard', [AuthController::class, 'dashboard']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

  
