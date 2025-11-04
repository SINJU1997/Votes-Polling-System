<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;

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



Route::get('/', [LoginController::class, 'create']);
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);


Route::get('/register', [UserController::class, 'create']);
Route::post('/registered', [UserController::class, 'store']);



Route::middleware(['auth'])->group(function () {
    // Admin
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/admin/add-poll', [AdminController::class, 'create']);
    Route::post('/add-poll', [AdminController::class, 'store'])->name('poll.store');
    Route::get('/admin/view-polls', [AdminController::class, 'index']);
    Route::get('/admin/poll/delete/{id}', [AdminController::class, 'destroy']);
    Route::put('/admin/update-poll/{id}', [AdminController::class, 'update']);

    Route::get('/download/csv/{poll}', [AdminController::class, 'downloadCsv']);
    Route::get('/download/excel/{poll}', [AdminController::class, 'downloadExcel']);

    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');

    // Voters
    Route::get('/voters/dashboard', [UserController::class, 'index'])->name('voters.dashboard');
    Route::post('/polls/{poll}/vote', [UserController::class, 'vote'])->name('polls.vote');

    Route::get('/voters/my-profile', [UserController::class, 'profile'])->name('voters.profile');;
    Route::get('/voters/my-profile/edit', [UserController::class, 'edit'])->name('voters.profile.edit');;
    Route::put('/voters/my-profile/update', [UserController::class, 'update'])->name('voters.profile.update');;
});
