<?php

namespace App\Controllers;

use App\Models\UserModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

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

if (password_verify($password, $user['password'])) {

    $key = getenv('JWT_SECRET');

    $payload = [
        'iss' => 'myci4app',          // issuer
        'iat' => time(),              // issued at
        'exp' => time() + 3600,       // 1 hour expiry
        'user_id' => $user['id'],
        'email' => $user['email']
    ];

    $token = JWT::encode($payload, $key, 'HS256');

    return json_encode([
        'status' => 'success',
        'token' => $token
    ]);
}


    return $this->response->setJSON([
        'status' => false,
        'message' => 'Registration failed'
    ]);
}


    public function login()
    {
        return view('login');
    }

    public function loginCheck()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        // DB se user lao
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return json_encode([
                'status' => 'error',
                'message' => 'Email not found'
            ]);
        }

        // password verify
        if (password_verify($password, $user['password'])) {

            return json_encode([
                'status' => 'success',
                'message' => 'Login successful'
            ]);

        } else {

            return json_encode([
                'status' => 'error',
                'message' => 'Invalid password'
            ]);
        }
    }
}

