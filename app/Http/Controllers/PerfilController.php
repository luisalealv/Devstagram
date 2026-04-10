<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PerfilController extends Controller
{
    public function index()
    {
        return view('perfil.index');
    }

    public function store (Request $request)
    {
        //Modificar el request
        $request->request->add(['username' =>Str::slug($request->username)]);
        //la regla: 'unique:users,username,'.Auth::user()->id permite que el usuario que esta cambiando su nombre y lo deje como esta sea validado y no salte como que ya existe
        $validated = $request->validate([
            'username' => ['required','unique:users,username,'.Auth::user()->id,'min:3','max:20']
       ]);

       if($request->imagen){
        $manager= new ImageManager(new Driver());
        $imagen = $request->file('imagen');
        //generar un id unico para las imagenes
        $nombreImagen = Str::uuid() . "." . $imagen->extension();
        //guardar la imagen en el servidor
        $imagenServidor = $manager->read($imagen);
        //agregamos efecto a la imagen con intervention
        $imagenServidor->scale(1000,1000);
        //agregamos la imagen a la carpeta en public donde se guardaran las imagenes
        $imagenPath = public_path('perfiles') . '/' . $nombreImagen;
        //una vez procesada la imagen entonces guardamos la imagen en la carpeta que creamos
        $imagenServidor -> save($imagenPath);

       }

       //guardar cambios
       $usuario= User::find(Auth::user()->id);
       $usuario->username = $request->username;
       $usuario->imagen = $nombreImagen ?? Auth::user()->imagen ?? null;
       $usuario->save(); 

       //Redireccionar
       return redirect()->route('posts.index', $usuario->username);

    }
}
