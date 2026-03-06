<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArtistasController extends Controller
{
    public function index()
    {
        $artistas = [
            ['nombre' => 'Bad Bunny', 'imagen' => 'images/artistas/badbunny.jpg'],
            ['nombre' => 'Taylor Swift', 'imagen' => 'images/artistas/taylorswift.jpg'],
            ['nombre' => 'The Weeknd', 'imagen' => 'images/artistas/theweeknd.jpg']
        ];

        return view('artistas', compact('artistas'));
    }
}