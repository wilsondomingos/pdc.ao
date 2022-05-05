<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \DB;
use Auth;
class Controller_Especilidade_Medica extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $Medico= \App\User::all();
        $especialidade= \App\Especialidade::all();
       // dd($Medico,$especialidade);
        return view('especialidadeMedica',compact('Medico','especialidade'));
    }


    public function marcar_consulta(){

        $id = Auth::user()->id;
     
        //$RCU= \App\Registro_clinico_Utente::all();

        $RCU = DB::table('registro_clinico__utentes')
        ->join('users', 'users.id', '=', 'registro_clinico__utentes.user_id') 
        ->where('registro_clinico__utentes.user_id', $id)
        ->select('registro_clinico__utentes.*')
        ->get();
       

       

        $Medico = DB::table('users')
        ->join('especialidades', 'especialidades.id', '=', 'users.especialidade_id') 
        ->select('users.*')
        ->get();

        $especialidade= \App\Especialidade::all();

   
      
            //dd( $RCU);
        return view('marcar_consulta',compact('Medico','especialidade','RCU'));
  
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
