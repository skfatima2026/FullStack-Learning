<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

use function PHPUnit\Framework\isEmpty;

class MyloginController extends MyController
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
        echo view('pages/mylogin');
    }

    public function dologin()
    {
        $model = new Sitefunction();
        $model->protect(false);

        $request    = $this->request->getJSON(true);
        $password = $request["password"];
        $email = $request["email"];

        //$this->request->getPost('password');

        $user = $model->get_single_row(TBL_ADMIN, "*",['admin_email' => $email]);   
        $this->dataModule['admin'] = $user;
        //return json_encode($user);

        // if (!$user || !password_verify($password, $user['admin_password']))  
        // {
        //     return $this->response->setJSON([
        //         'status'  => false,
        //         'message' => 'Invalid Input'
        //     ]);
        // }

        // $token = $this->getJWT([
        //     'id'    => $user['id'],
        //     'email' => $user['admin_email']
        // ]);
        if(isset($user["id"]))
        {


            $token = "dummy token";

        return $this->response->setJSON(['status'  => true,'message' => 'Login Successful','token'   => $token
        ]);

         
        }else{
           
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Invalid Input',
                'data' => $user
            ]);

        }
    }

    public function getJWT($userData)
    {
        $key = getenv('JWT_SECRET');

        $payload = [
            'iat'  => time(),
            'exp'  => time() + 3600,
            'data' => $userData
        ];

        return JWT::encode($payload, $key, 'HS256');
    }

    public function decodeJWT($token)
    {
        $key = getenv('JWT_SECRET');
        return JWT::decode($token, new Key($key, 'HS256'));   
    }

    public function hmac($data, $key)
    {
        return hash_hmac('sha256', $data, $key);
    }
}
