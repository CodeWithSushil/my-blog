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
            view('navbar') .
            view('register') .
            view('footer');
    }
}
