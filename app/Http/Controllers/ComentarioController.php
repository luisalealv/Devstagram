<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;
use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    //
    public function store(Request $request, User $user, Post $post)
    {
        //validar
        $request->validate([
            'comentario'=> 'required|max:255'
        ]);
        //almacenar el resultado
        Comentario::create([
            // $user es el dueño de la publicacion... y solo se pasa para cumplir con la llamada de route
            'user_id'=> Auth::user()->id, //paso el usuario autenticado - solo comentan usuarios autenticados -
            'post_id'=> $post->id,
            'comentario' => $request ->comentario 
        ]);

        //imprimir un mensaje
        return back()->with('mensaje', 'Comentario Realizado Correctamente');

    }
}
