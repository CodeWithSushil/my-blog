<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ForgetPassword extends BaseController
{
    public function index()
    {
        $data = [
            'title' => '- Forget password'
        ];
        return view('header', $data) .
               view('forget-password');
    }
}
