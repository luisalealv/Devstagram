<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\Factory;
use Illuminate\Contracts\Auth\StatefulGuard;

class LoginController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
       // dd($request->remember);
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
       ]);
    
   // Auth::attempt($request->only('email', 'password'), $request->remember);
    //    auth()->attempt([
    //     'email' => $request->email,
    //     'password' => $request->password        
    //     ],$request->remember);
        
       //el with permite pasar datos en ese caso generados en el controlado y consumidos en una vista: mensaje
       //el back vuelve a la pagina desde doonde en este caso se genero el POST y en este caso con el with con un mensaje de error
       if(!Auth::attempt($request->only('email', 'password'), $request->remember)){
          
            return back()->with('mensaje','Credenciales incorrectas');
       }

       return redirect()->route('posts.index', Auth::user()->username);
    }
}
