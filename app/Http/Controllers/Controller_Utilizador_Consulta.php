<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
class Controller_Utilizador_Consulta extends Controller
{


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $controlo_acesso= \App\Controlo_acesso::all();
        $especialidade= \App\Especialidade::all();
        return view('Registar_pessoal_clinico',compact('controlo_acesso','especialidade'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create( Request $request)
    {
        $data=$request->all();
       // dd($data);
        $controlo_acesso= \App\Controlo_acesso::all();
          if(($data['controlo_acesso_id']==2)){
            $data['controlo_acesso_id']=2;
            $numeropClino=random_int(1,100000);
            $numero="PC".$numeropClino;
           
            //dd($numero);
        
          }
          if(($data['controlo_acesso_id']==1)){
            $data['controlo_acesso_id']=3;
            $numeroAdmin=random_int(1,200000);
            $numero="AD".$numeroAdmin;
            //dd($numero);
           
          }
          //dd($data['controlo_acesso_id'],"");
         
         User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'morada'=> $data['morada'],
            'numero'=> $numero,
            'localidade'=> $data['localidade'],
            'Entidade_Financeira'=> $data['Entidade_Financeira'],
            'telefone'=> $data['telefone'],
            'dada_nascimento'=> $data['data_nascimento'],
            'codigo_postal'=> $data['codigo_postal'],
            'controlo_acesso_id'=> $data['controlo_acesso_id'],
            'especialidade_id'=> $data['especialidade_id'],
            
            
        ]);

        return redirect()->route('raiz');
    }


    public function Especificar_especialidade(){

        $utilizador= \App\User::all();
        $especialidade= \App\Especialidade::all();
        return view('Especificar_especialidade',compact('utilizador','especialidade'));
    }

    public function especificar(Request $request){

        $data=$request->all();
        if(isset($data['user_id'])){

       
        $utilizador= \App\User::find($data['user_id']);
        $utilizador->especialidade_id = $data['especialidade_id'];
        $utilizador->update($data);
        return redirect()->route('especialidade');
    }else{
       
        return redirect()->route('especialidade');
    }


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
