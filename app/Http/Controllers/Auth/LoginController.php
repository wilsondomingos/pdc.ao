<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo  = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }


    
    public function login(Request $request)
    {
       $credentials = $this->validate(request(),[
         //'email' => 'email|required|string',
         'numero' => 'required|string',
         // $this->nip() => 'required|string',
         'password' => 'required|string',
          //'status'=>'requerid|numeric',
       ]);

         $credentials = $request->only('numero','password');

     if(Auth::attempt($credentials))
      if(Auth::attempt(['numero' =>$request->numero, 'password'=>$request->password]))
      {
     
                
     return redirect()->route('raiz'); 
      
      }
      return redirect()->route('login')->withErrors(['numero' => trans('Credênciais inválidas!'),'password'  => trans('Credências inválidais!')]);
       
  }

}
