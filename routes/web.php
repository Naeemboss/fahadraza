<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\GateController;

use App\Http\Middleware\ValidUser;

Route::get('/', [UserController::class, 'index'])->name('index');

// Register
Route::view('register', 'register')->name('register');
Route::post('registerSave', [UserController::class, 'register'])->name('registerSave');

// Login
Route::view('login', 'login')->name('login');
Route::post('loginMatch', [UserController::class, 'login'])->name('loginMatch');

// Dashboard (after login)
Route::get('dashboard', [UserController::class, 'dashboardPage'])
->name('dashboard')
->middleware(ValidUser::class);
Route::get('dashboard/inner',[usercontroller::class,'innerpage'])->name('inner');
// Logout
Route::get('logout',[usercontroller::class,'logout'])->name('logout');

Route::get('/showUser', [TestController::class, 'showUser'])->name('showUser');

Route::get('/storeSession', [TestController::class, 'storeSession'])->name('storeSession');

Route::get('/deleteSession', [TestController::class, 'deleteSession'])->name('deleteSession');

// using the GateControlletr 
Route::get('/', [GateController::class, 'loginPage'])->name('index');

Route::post('/login', [GateController::class, 'login'])->name('login');

Route::get('/logout', [GateController::class, 'logout'])->name('logout');

Route::get('/dashboard', [GateController::class, 'dashboardPage'])->name('dashboard');

Route::get('/profile', [GateController::class, 'viewProfile'])->name('profile');

Route::get('/post', [GateController::class, 'viewPost'])->name('post');