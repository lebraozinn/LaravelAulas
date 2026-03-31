<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Aluno extends Controller
{
    function show(){
        $alunos = [
           (Object) ['nome'=>'tobas','telefone'=>666-777,'email'=>'tobas@gmail.com'],
            (Object) ['nome'=>'tonho','telefone'=>17489137,'email'=>'sfka@gmail.com'],
            (Object) ['nome'=>'prime','telefone'=>8938120,'email'=>'483ufm@gmail.com'],
        ];

       

        return view('aluno', compact('alunos'));
    }
    
}
