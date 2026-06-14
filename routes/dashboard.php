<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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

Route::get('/Dashboard_Admin', [DashboardController::class, 'index']);

Route::group(
[
	'prefix' => LaravelLocalization::setLocale(),
	'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
], function(){ 



///#####################################  Dashboard user  # ####################################
    Route::get('/dashboard/user', function () {
    return view('Dashboard.User.dashboard');
    })->middleware(['auth'])->name('dashboard.user');
///##################################### end Dashboard user  # ####################################

// ///#####################################  Dashboard Admin  # ####################################
//     Route::get('/dashboard/admin', function () {
//     return view('Dashboard.Admin.dashboard');
//     })->middleware(['auth', 'admin'])->name('dashboard.admin');
// ///##################################### end Dashboard Admin  # ####################################




require __DIR__.'/auth.php';

});






