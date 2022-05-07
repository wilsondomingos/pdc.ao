<?php

namespace App\Http\Controllers;
use App\Registro_clinico_Utente;
use Illuminate\Http\Request;
use Storage;
class Controller_Registo_clinico_Utente extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('RCU');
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
        $data=$request->all();
       
        $controlo_acesso= \App\Controlo_acesso::all();
          if(($data['Alergico']==1)){
            $data['Alergico']="Sim";

        
          }
          if(($data['Alergico']==0)){
            $data['Alergico']="Não";
           
          }
          if(request()->file('boletin')){
            $path = $request->file('boletin')->store('imagens','public');
        }
        $path1=null;
        if(request()->file('permissao_medica')){
          $path1 = $request->file('permissao_medica')->store('imagens','public');
      }
     // $path2=$path1;

          Registro_clinico_Utente::create([
            'genero' => $data['genero'],
            'G_sangueneo' => $data['sanguineo'],
            'alergico' => $data['Alergico'],
            'boletin_vacina' =>  $path,
            'user_id'=> $data['user_id'],
            'Permissao_medica'=>$path1,
            
            
        ]);
        return redirect()->route('raiz');
    }

    public function Actualizar_registo_clinico(){

        $RCU= \App\Registro_clinico_Utente::all();

        return view('Atualizar_RCU',compact('RCU'));
        //dd($RCU);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editar_RCU($id)
    {
        $RCU= \App\Registro_clinico_Utente::find($id);
        
        return view('Update_RCU',compact('RCU'));
        
    }



    public function download($id) {
      $RCU= \App\Registro_clinico_Utente::find($id);
      if (isset($RCU)) {
          $path =  Storage::disk('public')->getDriver()->getAdapter()->applyPathPrefix($RCU->boletin_vacina);
          return response()->download($path);
      }
      return redirect()->route('Actualizar_RCU');
  }

  public function permissao_medica($id) {
    $RCU= \App\Registro_clinico_Utente::find($id);
    if (isset($RCU)) {
        $path =  Storage::disk('public')->getDriver()->getAdapter()->applyPathPrefix($RCU->Permissao_medica);
        return response()->download($path);
    }
    return redirect()->route('Actualizar_RCU');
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
    public function update_RCU(Request $request, $id)
    {
        $data=$request->all();
        $RCU= \App\Registro_clinico_Utente::find($id);
        if(($data['Alergico']==1)){
            $data['Alergico']="Sim";

        
          }
          if(($data['Alergico']==0)){
            $data['Alergico']="Não";
           
          }
          if(request()->file('boletin')){
            $path = $request->file('boletin')->store('imagens','public');
        }
        if(request()->file('permissao_medica')){
          $path1 = $request->file('permissao_medica')->store('imagens','public');
          $RCU->Permissao_medica =  $path1;
      }
        $RCU->genero = $data['genero'];
        $RCU->G_sangueneo = $data['sanguineo'];
        $RCU->alergico = $data['Alergico'];
        $RCU->boletin_vacina =  $path ;
        $RCU->user_id = $data['user_id'];
     
        $RCU->update($data);
       return redirect()->route('Actualizar_RCU');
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
