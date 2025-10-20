<?php

namespace App\Http\Controllers;

class AcercaController extends Controller
{
    public function __invoke()
    {
        return view('acerca');
    }
}