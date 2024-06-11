<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Login extends MyController
{
    public function __construct()
    {
        parent::__construct();
        $this->dataModule=array();
        $this->dataModule = array();
        $this->dataModule['controller'] = $this;
    }

    public function index()
    {
        $post = $this->request->getPost();
        if (!empty($post)) {
         
                $model=new Sitefunction();
                $username = $this->request->getPost("useremail");
                $password = $this->request->getPost("password");
                $admin_find = $model->get_single_row(TBL_ADMIN, '*', array('admin_email' => $username));
                if (!empty($admin_find)) {
                    $storepass = $admin_find['admin_password'];
                    if ($this->verify_password($password, $storepass)) {
        
                        $this->session->set('admin_id',$admin_find["id"]);
                        $this->session->set('admin_name',$admin_find["admin_name"]);
                       return redirect()->to(DASHBOARD_PATH);
                    } else {
                        $this->dataModule['error_message'] = 'Invalid Email or Password';
                    }
                } else {
                    $this->dataModule['error_message'] = 'Invalid Email or Password';
                }
            }
        
        echo view('login/index.php',$this->dataModule);
    }
    
    public function logout()
    {
        return redirect()->to(LOGIN_PATH);
    }
}