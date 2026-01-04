<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect('/dashboard');
    });

    Route::get('/admin/settings', function () {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        return view('vendor.adminlte.components.widget.profile-widget');
    });
    Route::get('/admin/settings/change-password', function () {
        return view('vendor.adminlte.components.widget.change-password');
    });
    Route::get('/employee/create', function () {
        abort_unless(auth()->user()->hasPermission('create-post'), 403);
        return view('components.employee.create');
    });

});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/employees',[EmployeeController::class,'tableEmp'])->name('emp-list');

//Route POST
Route::post('/create-employees',[EmployeeController::class,'createEmp'])->name('emp-create');


