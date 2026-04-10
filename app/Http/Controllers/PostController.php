<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Importante para el  uso de authorize()

class PostController extends Controller
{
    //Esto aparece en el curso pero da error, laravel 11 lo utiliza en la ruta
   /*  public function __construct()
    {
        //middleware se ejecuta un poco antes de index y valida que este difinido auth
        $this->middleware('auth');
    } */

    use AuthorizesRequests; // Necesario para usar $this->authorize()

    public function index(User $user) 
    {
        //dd($user->username);
        $posts= Post::where('user_id' , $user->id)->latest()->paginate(5) ;
        return view('dashboard',[
            'user' => $user,
            'posts' => $posts
        ]);
    }

    public function create(){
       //dd('Creando Post....');
       return view('posts.create');
    }
// la diferencia entre store y create es q el primero almacena en lab bd
// y el segundo el que nos permite tener el formulario de tipo get
    public function store(Request $request)
    {
        //dd('Creando Publicación....');
         $request->validate([
            'titulo'=> 'required|max:255',
            'descripcion' => 'required',
            'imagen' => 'required'
        ]);

       /*  Post::create([
            'titulo' => $request ->titulo,
            'descripcion' => $request ->descripcion,
            'imagen' => $request -> imagen,
            'user_id' => Auth::user()->id
        ]); */

        // otra forma de crear - el anterior en una misma instancia realiza todo
        /* $post = new Post;
        $post ->titulo = $request->titulo;
        $post ->descripcion = $request->descripcion;
        $post ->imagen = $request->imagen;
        $post ->user_id = Auth::user()->id;
        $post->save(); */

        //otra forma de guardar datos teniendo creada relaciones
        $request->user()->posts()->create([
            'titulo' => $request ->titulo,
            'descripcion' => $request ->descripcion,
            'imagen' => $request -> imagen,
            'user_id' => Auth::user()->id
        ]);

        return redirect()->route('posts.index', Auth::user()->username);
    }

    public function show(User $user, Post $post)
    {
       return view('posts.show',[
        'post' => $post,
        'user' => $user
       ]); 
    }

    public function destroy (Post $post)
    {
       // dd('Eliminando Publicación....');
        $this->authorize('delete',$post);
//se agrego esta linea porque migrate de oncascade no funciona para laravel 11
        $post->comentarios()->delete();

        $post->delete();

        //Eliminar la imagen
        $imagen_path = public_path('uploads/' . $post->imagen);
        if(File::exists($imagen_path)){
            unlink($imagen_path);
        }

        return redirect()->route('posts.index', Auth::user()->username);
    }
}
