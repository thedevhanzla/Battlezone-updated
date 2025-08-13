<?php

use App\Http\Controllers\UserSite\FunctionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserSite\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/index', [HomeController::class,'index'])->name('UserSite.index');
Route::get('/about', [HomeController::class,'about'])->name('UserSite.about');
Route::get('/contact', [HomeController::class,'contact'])->name('UserSite.contact');
Route::get('/tournaments', [HomeController::class,'tournaments'])->name('UserSite.tournaments');
Route::get('/privacy', [HomeController::class,'privacy'])->name('UserSite.privacy');
Route::get('/refund', [HomeController::class,'refund'])->name('UserSite.refund');
Route::get('/responsiblegaming', [HomeController::class,'responsiblegaming'])->name('UserSite.responsiblegaming');
Route::get('/termsservices', [HomeController::class,'termsservices'])->name('UserSite.termsservices');
Route::get('/matchslots', [HomeController::class,'matchslots'])->name('UserSite.matchslots');
// Route::get('/login', [HomeController::class,'login'])->name('user.login');
// Route::get('/register', [HomeController::class,'registerview'])->name('user.register-view');
// Show authentication form (GET)
Route::get('/', [HomeController::class, 'userauthentication'])
     ->name('UserSite.userauthentication');

// Handle login (POST)
Route::post('/userauthentication/login', [FunctionController::class, 'login'])
     ->name('login');

// Handle registration (POST)
Route::post('/userauthentication/register', [FunctionController::class, 'register'])
     ->name('register');

// Handle logout (POST)
Route::post('/userauthentication/logout', [FunctionController::class, 'logout'])
     ->name('logout');