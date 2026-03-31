<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Curso extends Controller
{
    function show(){
        $cursos = [
           (Object) ['nome'=>'DS','horario'=>'7h-12h'],
            (Object) ['nome'=>'Pt','horario'=>'8h-13h']
           
        ];

       

        return view('curso', compact('cursos'));
    }
    
}
