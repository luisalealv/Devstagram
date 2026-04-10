<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    //
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request){
        //dd($request); //die and dump, imprime y detiene la ejecucion 
        //dd($request->get('username'));
        
        //Modificar el request
        $request->request->add(['username' =>Str::slug($request->username)]);

        //Validación
        $validated = $request->validate([
            'name' => 'required|max:30',
            'username' => 'required|unique:users|min:3|max:20',
            'email' => 'required|unique:users|email|max:60',
            'password' => 'required|confirmed|min:6'
        ]);

        User::create([
            'name'=> $request->name,
            'username' =>$request->username,
            'email' => $request -> email,
            'password' => Hash::make( $request -> password)
        ]);

        //dd('creando usuario');

        //Autenticar un usuario
        
        Auth::attempt($request->only('email', 'password'));
        /* auth()->attempt([
            'email' => $request->email,
            'password' => $request->password
        ]); */

        //redireccionar
        return redirect()->route('posts.index', Auth::user()->username);
        
    } 
}