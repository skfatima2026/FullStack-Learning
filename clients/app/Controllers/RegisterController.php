<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;
use PDO;

class RegisterController extends MyController{

    protected $dataModule;
    public function __construct()
    {
        parent::__construct();

        $this->dataModule=[];
        $this->dataModule['controller']=$this;
    }

    public function index()
    {
        
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['team']= $model->get_all_rows(TBL_TEAM,"*");

        return view('pages/register',$this->dataModule);
       
    }
    public function saves()
    {
    $post = $this->request->getPost();   
    $file = $this->request->getFile('userfile');

    $imageName = null; 
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $imageName = $file->getRandomName();
        $file->move(FCPATH . 'uploads', $imageName);
    }    

    $data = [
        'name'     => $post['name'] ?? '',
        'position' => $post['position'] ?? '',
        'image'    => $imageName
    ];

    $model = new Sitefunction();
    $model->protect(false);
    $model->insert_data('tbl_team', $data);

    }
public function getUser()
{
    $model = new Sitefunction();
    $teamData = $model->get_all_rows('tbl_team', "id,name,position,image");
    $this->dataModule['team'] = $teamData;
    return view('pages/view', $this->dataModule); 
}

}
?>     


