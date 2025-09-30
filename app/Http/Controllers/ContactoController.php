<?php

namespace App\Http\Controllers;

class ContactoController extends Controller
{
    public function index()
    {
        return view('contactos.index');
    }
}