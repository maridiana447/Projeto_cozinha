<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function inicio(Request $request)
    {
        $funcionario = $request->funcionario;
        $aluno = $request->aluno;
        $sou_aluno = $request->sou_aluno;
        return view('inicio')->with('funcionario', $funcionario)->with('aluno', $aluno)->with('sou_aluno', $sou_aluno);
    }
}
