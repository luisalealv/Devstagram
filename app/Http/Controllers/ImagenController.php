<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Laravel\Facades\Image;

class ImagenController extends Controller
{
    //
    public function store(Request $request)
    {
        $manager= new ImageManager(new Driver());
        $imagen = $request->file('file');
        //generar un id unico para las imagenes
        $nombreImagen = Str::uuid() . "." . $imagen->extension();
        //guardar la imagen en el servidor
        $imagenServidor = $manager->read($imagen);
        //agregamos efecto a la imagen con intervention
        $imagenServidor->scale(1000,1000);
        //agregamos la imagen a la carpeta en public donde se guardaran las imagenes
        $imagenPath = public_path('uploads') . '/' . $nombreImagen;
        //una vez procesada la imagen entonces guardamos la imagen en la carpeta que creamos
        $imagenServidor -> save($imagenPath);

        //retornamos nombre de la imagen generado
        return response()->json(['imagen'=>$nombreImagen]);
        
    }
}
