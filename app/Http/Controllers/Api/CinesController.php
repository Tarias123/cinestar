<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CinesController extends Controller
{
    public function Cines()
    {
        $cines = DB::Select('call sp_getCines()') ;
        if (!$cines) {
            return response()->json(['message' => 'No se encontraron cines'], 404);
        }
        return response()->json($cines);
    }

    public function Cine($id){
        $cine = DB::Select('call sp_getCine(?)', [$id]) ;
        if (!$cine) {
            return response()->json(['message' => 'No se encontraron cines'], 404);
        }
        return response()->json($cine);
    }

    public function CineTarifas($id){
        $cine = DB::Select('call sp_getCineTarifas(?)', [$id]) ;
        if (!$cine) {
            return response()->json(['message' => 'No se encontraron Tarifas para este cine'], 404);
        }
        return response()->json($cine);
    }


}
