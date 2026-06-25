<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CursoController;  
use Illuminate\Support\Facades\DB;

Route::get('/test-db', function () {
    return DB::connection()->getPdo()
        ? 'Conectado correctamente a MySQL'
        : 'Error de conexión';
});

use App\Http\Controllers\PdfController;

Route::get('/pdf', [PdfController::class, 'index']);
Route::post('/pdf', [PdfController::class, 'procesar'])->name('pdf.procesar');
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

Route::get('/', HomeController::class);

/* Route::controller(CursoController::class)->group(function(){
    Route::get('cursos', 'index');
    Route::get('cursos/create', 'create');
    Route::get('cursos/{curso}', 'show'); 

    Route::post('cursos', 'store');  

}); */

Route::get('cursos',[CursoController::class, 'index'])->name('cursos.index');
Route::get('cursos/create',[CursoController::class, 'create'])->name('cursos.create');
Route::get('cursos/{objform}/update',[CursoController::class, 'update'])->name('cursos.update');
Route::put('cursos/{objform}',[CursoController::class, 'update2'])->name('cursos.update2');
Route::post('cursos',[CursoController::class, 'store'])->name('cursos.store');
Route::get('cursos/show',[CursoController::class, 'show'])->name('cursos.show');


Route::get('cursos/carga',[CursoController::class, 'carga'])->name('cursos.carga');
Route::post('cursos/carga',[CursoController::class, 'carga2'])->name('cursos.carga2');

Route::get('cursos/{objform2}/editarcarga',[CursoController::class, 'editarcarga'])->name('cursos.editarcarga');
Route::put('cursos/editarcarga2/{objform2}',[CursoController::class, 'editarcarga2'])->name('cursos.editarcarga2');

Route::put('cursos/editarcarga3/{objform2}',[CursoController::class, 'editarcarga3'])->name('cursos.editarcarga3');

Route::get('cursos/fillPDFFile',[CursoController::class, 'fillPDFFile'])->name('cursos.fillPDFFile');