<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;
use Firebase\JWT\JWT;  


class LoginController extends MyController
{
    protected $dataModule;

    public function __construct()
    {
        parent::__construct();
        $this->dataModule = [];
        $this->dataModule['controller'] = $this;
    }

    public function index()
    {
        return view('pages/login', $this->dataModule);
    }
    public function save()
    {
        $post = $this->request->getPost();

        $rules = [ 'email' => 'required','password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => false,'errors' => $this->validator->getErrors() ]); 
        }

        $model = new Sitefunction();
        $model->protect(false);

        $email = trim($post['email']);
        $user = $model->setTable('tbl_admin')->where('admin_email', $email)->first();

        if (!$user) {
            return $this->response->setJSON(['status' => false, 'message' => 'Email not found']);
}
       if (!password_verify(trim($post['password']), $user['admin_password'])) {
            return $this->response->setJSON(['status'  => false,'message' => 'Incorrect password'
    ]);
}



        $key = getenv('JWT_SECRET');

        $payload = [
            'iss' => SITE_URL,
            'aud' => SITE_URL,
            'iat' => time(),
            'exp' => time() + 3600,
            'data' => [
                'id' => $user['id'],
                'email'    => $user['admin_email']
            ]
        ];

        $token = JWT::encode($payload, $key, 'HS256');
        return $this->response->setJSON(['status' => true,'token'  => $token
        ]);
    }
}
