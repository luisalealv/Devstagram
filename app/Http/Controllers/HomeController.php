<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        //followings->toarray me trae como arreglo los datos de usuario que son seguidores
        // por lo que si quiero solo el id uso pluck y los campos que quiero 
       
        //obtener a quienes seguimos
        $ids=Auth::user()->followings->pluck('id')->toArray();
        //filtramos por user_id de las personas que estamos siguiendo (arreglo $ids)
        $posts = Post::whereIn('user_id',$ids)->latest()->paginate(20);
       
        return view('home', [
            'posts' => $posts
        ]);
    }
}
