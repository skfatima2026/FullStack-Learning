<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class UserController extends MyController
{
    protected $dataModule;

    public function __construct(){
        parent::__construct();

        $this->dataModule = [];
        $this->dataModule['controller'] = $this;
    }
    public function index()
    {

        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['team'] = $model->get_all_rows(TBL_TEAM, "*", ['status'=>1,0]);

        return view('pages/user_form',$this->dataModule); 
    }

    public function save()
    {
        $post = $this->request->getPost();

    $rules = [
        'name' => 'required',
        'position' => 'required'
    ];

    if (!$this->validate($rules)) {
        return $this->response->setJSON([
            'status' => 'error',
            'errors' => $this->validator->getErrors()
        ]);
    }

    $data = ['name' => $post['name'], 'position' => $post['position']];

    $model = new Sitefunction();
    $model->protect(false);
    $model->insert_data('tbl_team',$data);

    $users = $model->get_all_rows('tbl_team', "name,position", ['status' => 0]);

    return $this->response->setJSON(['status' => 'success', 'users' => $users]);
    }
    public function getUsers()
    {
        $model = new Sitefunction();
        $users = $model->get_all_rows('tbl_team', "name,position", ['status' => 1,0]);

        return $this->response->setJSON($users);
    }
} 