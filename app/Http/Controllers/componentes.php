<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Componentes extends Controller
{
    function show(){
        $componentes = [
           (Object) ['nome'=>'DS','horario'=>'1h-12h'],
            (Object) ['nome'=>'PW','horario'=>'14-17h']
           
        ];

       

        return view('componente', compact('compomentes'));
    }
    
}