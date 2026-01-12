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
    $userModel = new \App\Models\UserModel();

    $name     = $this->request->getPost('name');
    $email    = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    // validation
    if ($name == '' || $email == '' || $password == '') {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'All fields are required'
        ]);
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $data = [
        'name' => $name,
        'email' => $email,
        'password' => $hashedPassword
    ];

    if ($userModel->insert($data)) {
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Registration successful'
        ]);
    } else {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Registration failed'
        ]);
    }
}

        // insert into DB
        if ($userModel->insert($data)) {
            return redirect()->to('/login')->with('success', 'Registration successful');
        } else {
            return redirect()->back()->with('error', 'Registration failed');
        }
    }
}
