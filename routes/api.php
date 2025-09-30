<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CinesController;
use App\Http\Controllers\Api\PeliculasController;


route::get('/cines', [CinesController::class, 'Cines']);
route::get('/cines/{id}', [CinesController::class, 'Cine']);
route::get('/cines/{id}/tarifas', [CinesController::class, 'CineTarifas']);



route::get('/peliculas', [PeliculasController::class, 'Peliculas']);
route::get('/peliculas/{id}', [PeliculasController::class, 'Pelicula']);
route::get('/peliculas/estado/{estado}', [PeliculasController::class, 'EstadoPelicula']);




