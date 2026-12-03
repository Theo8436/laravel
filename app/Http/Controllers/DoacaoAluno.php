<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DoacaoAluno extends Controller
{
    public function doacao()
    {
        return view('aluno.doacao');
    }
}