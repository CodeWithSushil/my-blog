<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Login extends BaseController
{
    public function index()
    {
        $data = [
            'title' => '- Login'
        ];

        return view('header', $data) .
            // view('navbar') .
            view('login');
           // view('footer');
    }

    public function login(){
        print('<pre>');
        var_dump($_POST);
    }
}
