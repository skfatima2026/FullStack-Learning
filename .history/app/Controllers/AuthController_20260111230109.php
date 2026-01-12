<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function register()
    {
        return view('register');
    }

    public function registerPost()
    {
        $userModel = new UserModel();

        // form data receive
        $name     = $this->request->getPost('name');
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // basic validation
        if ($name == '' || $email == '' || $password == '') {
            return redirect()->back()->with('error', 'All fields are required');
        }

        // password hash
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // data array for DB
        $data = [
            'name'     => $name,
            'email'    => $email,
            'password' => $hashedPassword
        ];

        // insert into DB
        if ($userModel->insert($data)) {
            return redirect()->to('/login')->with('success', 'Registration successful');
        } else {
            return redirect()->back()->with('error', 'Registration failed');
        }
    }
}
