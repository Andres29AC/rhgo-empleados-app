<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('employees.index');
});

Auth::routes(['register' => false]);

// Ruta para cambiar el idioma
Route::get('locale/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'es'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('locale');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    Route::get('/employees/trash', 'EmployeeController@trash')->name('employees.trash');
    Route::post('/employees/{employee}/restore', 'EmployeeController@restore')->name('employees.restore');
    Route::delete('/employees/{employee}/force', 'EmployeeController@forceDelete')->name('employees.forceDelete');
    Route::get('/employees/{employee}/duplicate', 'EmployeeController@duplicate')->name('employees.duplicate');
    Route::patch('/employees/{employee}/status', 'EmployeeController@changeStatus')->name('employees.status');
    Route::get('/employees/{employee}/detail', 'EmployeeController@detail')->name('employees.detail');
    Route::get('/employees/export', 'EmployeeController@exportCsv')->name('employees.export');
    Route::resource('employees', 'EmployeeController');
    
    // Logs de auditoría
    Route::get('/logs', 'LogController@index')->name('logs.index');
    Route::delete('/logs/clear', 'LogController@clear')->name('logs.clear');
    
    // Redirigir /home al listado de empleados
    Route::get('/home', function () {
        return redirect()->route('employees.index');
    });
});
