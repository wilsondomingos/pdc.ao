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



Auth::routes();

Route::get('/','Controller@index')->name('raiz');


/**Utente Normal */
Route::get('especialidade','Controller_Especilidade_Medica@index')->Middleware('auth');
Route::get('RCU','Controller_Registo_clinico_Utente@index')->Middleware('auth');
Route::get('Actualizar_registo_clinico','Controller_Registo_clinico_Utente@Actualizar_registo_clinico')->name('Actualizar_RCU')->Middleware('auth');
Route::post('registo_CU','Controller_Registo_clinico_Utente@store')->Middleware('auth');
Route::get('editar_RCU/{id}','Controller_Registo_clinico_Utente@editar_RCU')->Middleware('auth');
Route::get('/download/{id}', 'Controller_Registo_clinico_Utente@download');
Route::get('/permissao_medica/{id}', 'Controller_Registo_clinico_Utente@permissao_medica');


Route::post('/update_RCU/{id}','Controller_Registo_clinico_Utente@update_RCU')->Middleware('auth');
Route::get('marcar_consulta','Controller_Especilidade_Medica@marcar_consulta')->name('marcarconsulta')->Middleware('auth');
Route::post('marcar','Controller_consulta@marcar')->Middleware('auth');
Route::get('Minhas_Consultas','Controller_consulta@Minhas_Consultas')->Middleware('auth');





/** Pessoal Clinico */

Route::get('pessoal_clinico','Controller_Utilizador_Consulta@index')->Middleware('auth');
Route::post('register_pessoal_clinico','Controller_Utilizador_Consulta@create')->Middleware('auth');

Route::get('Especificar_especialidade','Controller_Utilizador_Consulta@Especificar_especialidade')->name('especialidade')->Middleware('auth');
Route::get('especificar','Controller_Utilizador_Consulta@especificar')->Middleware('auth');







/** Pessaol Administrativo */



