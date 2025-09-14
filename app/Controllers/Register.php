<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Register extends BaseController
{
    public function index()
    {
        $data = [
            'title' => '- Register'
        ];

        return view('header', $data) .
            view('register');
    }

    public function register()
    {
        echo '<pre>';
        print_r($_POST);
    }
}
