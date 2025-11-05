<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {   
        $data = [
            'titulo' => 'Sistema de Estudiantes'
        ];
        return view('welcome_message', $data);
    }
}
