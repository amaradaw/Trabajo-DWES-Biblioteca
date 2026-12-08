<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;

class AdminController extends Controller
{
    public function index()
    {
        $totalAutores = Autor::count();
        $totalLibros = Libro::count();

        return view('admin.index', compact('totalAutores', 'totalLibros'));
    }
}