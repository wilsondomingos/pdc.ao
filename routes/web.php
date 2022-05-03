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
Route::get('especialidade','Controller_Especilidade_Medica@index');
Route::get('RCU','Controller_Registo_clinico_Utente@index');
Route::get('Actualizar_registo_clinico','Controller_Registo_clinico_Utente@Actualizar_registo_clinico')->name('Actualizar_RCU');
Route::post('registo_CU','Controller_Registo_clinico_Utente@store');
Route::get('editar_RCU/{id}','Controller_Registo_clinico_Utente@editar_RCU');

Route::post('/update_RCU/{id}','Controller_Registo_clinico_Utente@update_RCU');

/** Pessoal Clinico */

Route::get('pessoal_clinico','Controller_Utilizador_Consulta@index');
Route::post('register_pessoal_clinico','Controller_Utilizador_Consulta@create');





/** Pessaol Administrativo */



