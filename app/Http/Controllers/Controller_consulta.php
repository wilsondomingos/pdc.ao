<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Consulta;
use \DB;
use Auth;

class Controller_consulta extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }
    public function marcar(Request $request){

        $data=$request->all();

       // dd($data);
        if(!isset($data['registro_clinico__utente_id']))
        {
            flash('Os teus dados não têm registo clinico')->error();
            return redirect()->route('marcarconsulta');
        }
     
        if($data['especialidade_id']==4){
            //dd($data);
            if(!isset($data['Permissao_medica'])){
            //if( $data['Permissao_medica']==null)
            //dd($data);
            flash('Você não tem permissão medica para marcar esse exame,vai ao menu RCU ')->error();
            return redirect()->route('marcarconsulta');
        }else{

            Consulta::create([
                'registro_clinico__utente_id' => $data['registro_clinico__utente_id'],
                'especialidade_id' => $data['especialidade_id'],
                'data_marcacao' => $data['data_macacao'],

                
                  
            ]);
            flash('Marcação feita, aguarde o aprovação do medico')->success();
            return redirect()->route('marcarconsulta');

        }
        }
    
            Consulta::create([
                'registro_clinico__utente_id' => $data['registro_clinico__utente_id'],
                'especialidade_id' => $data['especialidade_id'],
                'data_marcacao' => $data['data_macacao'],

                
                  
            ]);
            flash('Marcação feita, aguarde o aprovação do medico')->success();
            return redirect()->route('marcarconsulta');
     
      
    }


    public function Minhas_Consultas(){
        $id = Auth::user()->id;

        $Medico = DB::table('users')
        ->join('especialidades', 'especialidades.id', '=', 'users.especialidade_id') 
        ->select('users.*')
        ->get();

        $Consulta = DB::table('consultas')
        ->join('registro_clinico__utentes', 'registro_clinico__utentes.id', '=', 'consultas.registro_clinico__utente_id') 
        ->join('users', 'users.id', '=', 'registro_clinico__utentes.user_id') 
        ->join('especialidades', 'especialidades.id', '=', 'consultas.especialidade_id') 

        ->where('registro_clinico__utentes.user_id', $id)
        //->where('users.especialidade_id', '=',NULL)
        ->select('registro_clinico__utentes.*','users.*','especialidades.Tipo','especialidades.id','consultas.*')
        ->get();
      //  dd($Consulta, $Medico);
        return view('MinhasConsultas',compact('Consulta','Medico'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
       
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
