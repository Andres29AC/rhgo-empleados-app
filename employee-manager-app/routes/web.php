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

Route::get('locale/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'es'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('locale');

Route::middleware(['auth'])->group(function () {
    // Reporte de activos (se registra antes para evitar conflicto con /employees/{employee})
    Route::get('/employees/summary', 'EmployeeController@activeSummary')->name('employees.summary');
    
    Route::get('/employees/trash', 'EmployeeController@trash')->name('employees.trash');
    Route::post('/employees/{employee}/restore', 'EmployeeController@restore')->name('employees.restore');
    Route::delete('/employees/{employee}/force', 'EmployeeController@forceDelete')->name('employees.forceDelete');
    Route::get('/employees/{employee}/duplicate', 'EmployeeController@duplicate')->name('employees.duplicate');
    Route::patch('/employees/{employee}/status', 'EmployeeController@changeStatus')->name('employees.status');
    Route::get('/employees/{employee}/detail', 'EmployeeController@detail')->name('employees.detail');
    Route::get('/employees/export', 'EmployeeController@exportCsv')->name('employees.export');
    
    Route::post('/employees/{employee}/renew', 'EmployeeController@renew')->name('employees.renew');
    
    Route::resource('employees', 'EmployeeController');
    
    Route::get('/logs', 'LogController@index')->name('logs.index');
    Route::delete('/logs/clear', 'LogController@clear')->name('logs.clear');

    Route::get('/catalogs', 'CatalogController@index')->name('catalogs.index');
    Route::post('/catalogs/areas', 'CatalogController@storeArea')->name('catalogs.areas.store');
    Route::delete('/catalogs/areas/{id}', 'CatalogController@destroyArea')->name('catalogs.areas.destroy');
    Route::patch('/catalogs/areas/{id}/status', 'CatalogController@toggleAreaStatus')->name('catalogs.areas.status');
    Route::post('/catalogs/cargos', 'CatalogController@storeCargo')->name('catalogs.cargos.store');
    Route::delete('/catalogs/cargos/{id}', 'CatalogController@destroyCargo')->name('catalogs.cargos.destroy');
    Route::patch('/catalogs/cargos/{id}/status', 'CatalogController@toggleCargoStatus')->name('catalogs.cargos.status');
    Route::post('/catalogs/locales', 'CatalogController@storeLocal')->name('catalogs.locales.store');
    Route::delete('/catalogs/locales/{id}', 'CatalogController@destroyLocal')->name('catalogs.locales.destroy');
    Route::patch('/catalogs/locales/{id}/status', 'CatalogController@toggleLocalStatus')->name('catalogs.locales.status');

    Route::get('/contracts', 'ContractController@index')->name('contracts.index');
    
    Route::get('/home', function () {
        return redirect()->route('employees.index');
    });
});
