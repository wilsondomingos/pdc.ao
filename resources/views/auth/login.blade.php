@extends('layouts.app1')

@section('content')

        <div id="loginbox">            
            <form  class="form-vertical"  method="POST" action="{{ route('login') }}">
            @csrf
				 <div class="control-group normal_text"> 
				 <h3>  <!-- <img src="img/logo.png" alt="Logo" /> -->Login</h3>
				 </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            


                            <span class="add-on bg_lg"><i class="icon-user"> </i></span><input id="text" type="numero" class="form-control @error('numero') is-invalid @enderror" name="numero" value="{{ old('numero') }}" required autocomplete="numero" autofocus>

                                    @error('numero')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                          

                           <span class="add-on bg_ly"><i class="icon-lock"></i></span>  <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <span class="pull-left"><a href="#" class="flip-link btn btn-info" id="to-recover"> @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif</a></span>
                   
                    <span class="pull-right"><button class="btn btn-success" type="submit"> {{ __('Login') }}</button></span>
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


         





        </div>
        
        <script src="js/jquery.min.js"></script>  
        <script src="js/matrix.login.js"></script> 
  



@endsection
