<?php

// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Serie;

class HomeController extends Controller
{
    public function index()
    {
        $movies = Movie::take(6)->get(); // Muestra las 6 primeras películas
        $series = Serie::take(6)->get(); // Muestra las 6 primeras series
        return view('welcome', compact('movies', 'series'));
    }
}
