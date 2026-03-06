<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventosController extends Controller
{
    public function index()
    {
       $eventos = [
    0 => [
        'titulo' => 'Corona Capital',
        'imagen' => 'images/home/eventos/evento1.jpg',
        'descripcion' => 'Uno de los festivales más importantes de México.'
    ],
    1 => [
        'titulo' => 'EDC México',
        'imagen' => 'images/home/eventos/evento2.jpg',
        'descripcion' => 'Festival internacional de música electrónica.'
    ],
    2 => [
        'titulo' => 'Vive Latino',
        'imagen' => 'images/home/eventos/evento3.jpg',
        'descripcion' => 'Evento icónico del rock en español.'
    ]
];

         return view('eventos', compact('eventos'));
    }

    public function show($id)
    {
        $eventos = [
    0 => [
        'titulo' => 'Corona Capital',
        'imagen' => 'images/home/eventos/evento1.jpg',
        'descripcion' => 'Uno de los festivales más importantes de México.'
    ],
    1 => [
        'titulo' => 'EDC México',
        'imagen' => 'images/home/eventos/evento2.jpg',
        'descripcion' => 'Festival internacional de música electrónica.'
    ],
    2 => [
        'titulo' => 'Vive Latino',
        'imagen' => 'images/home/eventos/evento3.jpg',
        'descripcion' => 'Evento icónico del rock en español.'
            ],
        ];

        if (!isset($eventos[$id])) {
            abort(404);
        }

        $evento = $eventos[$id];

        return view('detalle', compact('evento'));
    }
}