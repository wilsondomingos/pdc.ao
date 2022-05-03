@extends('layouts.app1')

@section('content')




<div id="loginbox">            
            <form  class="form-vertical" method="POST" action="{{ asset('register_pessoal_clinico') }}">
            @csrf
				 <div class="control-group normal_text"> 
				 <h3>  <!-- <img src="img/logo.png" alt="Logo" /> -->Registar Pessoal Clinico</h3>
				 </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            


                        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                            
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>


                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                           

                            <div class="col-md-6">
                           
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                           
                        </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="morada" class="col-md-4 col-form-label text-md-right">Morada</label>

                            <div class="col-md-6">
                                <input id="morada" type="text" class="form-control @error('morada') is-invalid @enderror" name="morada" value="{{ old('morada') }}" required autocomplete="morada">

                                @error('morada')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="numero" class="col-md-4 col-form-label text-md-right">Número</label>

                            <div class="col-md-6">
                                <input id="numero" type="text" class="form-control @error('numero') is-invalid @enderror" name="numero" value="{{ old('numero') }}" required autocomplete="numero">

                                @error('numero')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="localidade" class="col-md-4 col-form-label text-md-right">Localidade</label>

                            <div class="col-md-6">
                                <input id="localidade" type="text" class="form-control @error('localidade') is-invalid @enderror" name="localidade" value="{{ old('localidade') }}" required autocomplete="localidade">

                                @error('localidade')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="telefone" class="col-md-4 col-form-label text-md-right">Telefone</label>

                            <div class="col-md-6">
                                <input id="telefone" type="text" class="form-control @error('telefone') is-invalid @enderror" name="telefone" value="{{ old('telefone') }}" required autocomplete="telefone">

                                @error('telefone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="data_nascimento" class="col-md-4 col-form-label text-md-right">Data De Nascomento</label>

                            <div class="col-md-6">
                                <input id="data_nascimento" type="date" class="form-control @error('data_nascimento') is-invalid @enderror" name="data_nascimento" value="{{ old('data_nascimento') }}" required autocomplete="data_nascimento">

                                @error('data_nascimento')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="Entidade_Financeira" class="col-md-4 col-form-label text-md-right">Entidade Financeira</label>

                            <div class="col-md-6">
                                <input id="Entidade_Financeira" type="text" class="form-control @error('Entidade_Financeira') is-invalid @enderror" name="Entidade_Financeira" value="{{ old('Entidade_Financeira') }}" required autocomplete="Entidade_Financeira">

                                @error('Entidade_Financeira')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="codigo_postal" class="col-md-4 col-form-label text-md-right">Código Postal</label>

                            <div class="col-md-6">
                                <input id="codigo_postal" type="text" class="form-control @error('codigo_postal') is-invalid @enderror" name="codigo_postal" value="{{ old('codigo_postal') }}" required autocomplete="codigo_postal">

                                @error('codigo_postal')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>


                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                        <div class="form-group row">
                            <label for="controlo_acesso_id" class="col-md-4 col-form-label text-md-right">Controlo de Acesso</label>

                            <div class="col-md-6">
                            
                <div class="form-group">
                    <input type="radio"  name="controlo_acesso_id" id="controlo_acesso_id" class="form'control ml-2" value="1" required > Administração
                    <input type="radio" name="controlo_acesso_id" id="controlo_acesso_id" class="form'control ml-5" value="2" required checked> Pessoal Médico
                  </div>
                 
     
                  <div class="form-group box 2">
                    <label>Especialidade</label>
                    <select type="text" name="especialidade_id" class="form-control" >
                    <option value="{{null}}">Especialidade</option>
                       
                        @foreach($especialidade as $esp)
                       <option value="{{$esp->id}}">{{$esp->Tipo}}</option>
                        @endforeach       
                    </select>
         
                      
                    </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
               
      


                <div class="form-actions">
                <span class="pull-right"><button class="btn btn-success" type="submit"> {{ __('Register') }}</button></span>
                   
                </div>
            </form>

           

                               


            <form id="recoverform" action="#" class="form-vertical">
				<p class="normal_text">Enter your e-mail address below and we will send you instructions how to recover a password.</p>
				
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lo"><i class="icon-envelope"></i></span><input type="text" placeholder="E-mail address" />
                        </div>
                    </div>
               
                <div class="form-actions">
                    <span class="pull-left"><a href="#" class="flip-link btn btn-success" id="to-login">&laquo; voltar para login</a></span>
                    <span class="pull-right"><a class="btn btn-info"/>Recuperar</a></span>
                </div>
            </form>














@endsection
