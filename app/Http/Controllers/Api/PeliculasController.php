<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PeliculasController extends Controller
{
    public function Peliculas()
    {
        $peliculas = DB::Select('call sp_getPeliculass()') ;
        if (!$peliculas) {
            return response()->json(['message' => 'No se encontraron peliculas'], 404);
        }
        return response()->json($peliculas);
    }

    public function Pelicula($id){
        $pelicula = DB::Select('call sp_getPelicula(?)', [$id]) ;
        if (!$pelicula) {
            return response()->json(['message' => 'No se encontraron peliculas'], 404);
        }
        return response()->json($pelicula);
    }
    
  public function EstadoPelicula($estado)
{
    if (strtolower($estado) === 'estreno') {
        $idestado = 1;
    } elseif (strtolower($estado) === 'cartelera') {
        $idestado = 2;
    } else {
        return response()->json(['message' => 'Estado no válido'], 400);
    }

    $peliculas = DB::Select('call sp_getPeliculas(?)', [$idestado]);

    if (empty($peliculas)) {
        return response()->json(['message' => 'No se encontraron películas'], 404);
    }

    return response()->json($peliculas);
}



}
