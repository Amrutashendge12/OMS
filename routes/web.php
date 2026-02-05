<?php

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\HrController;
use App\Http\Controllers\admin\EmployeeController;
use App\Http\Controllers\admin\ProfileController;
use App\Http\Controllers\admin\AttendanceController;

use App\Http\Controllers\Auth\RegisterController;
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
       
        Route::get('/profile/index', [ProfileController::class, 'myProfile'])->name('profile.index');
        Route::get('/profile/edit', [ProfileController::class, 'editProfile'])->name('profile.edit');
        Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');

        Route::get('/change-password', [ProfileController::class, 'changePassword'])->name('password.change');
        Route::post('/change-password', [ProfileController::class, 'updatePassword'])->name('password.update');

        Route::get('/users/inactive', [UserController::class, 'inactive'])->name('users.inactive');
        Route::post('/users/{id}/activate', [UserController::class, 'activate'])->name('users.activate');
        Route::resource('users', UserController::class);
        Route::resource('hrs', HrController::class);
        Route::resource('employees', EmployeeController::class);
        Route::resource('attendances', AttendanceController::class);
    });

