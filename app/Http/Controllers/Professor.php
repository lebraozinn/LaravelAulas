<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Professor extends Controller
{
    function show(){
        $professores = [
           (Object) ['nome'=>'Felipe','telefone'=>666-777],
            (Object) ['nome'=>'marcela','telefone'=>17489137]
           
        ];

       

        return view('professor', compact('professores'));
    }
    
}