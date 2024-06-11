<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Termsandpolicy extends MyController
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        $this->utc_time = date('Y-m-d H:i');
        $this->utc_date = date('Y-m-d');
        $this->dataModule = array();
        $this->dataModule['controller'] = $this;
    }

    public function index()
    {   
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['policy'] = $model->get_all_rows(TBL_POLICY, "*" );
        $this->dataModule['aboutus'] = $model->get_all_rows(TBL_ABOUT_US, "*");    
        $this->dataModule['about'] = $model->get_all_rows(TBL_ABOUT_US, "*" );
        $this->dataModule['company'] = $model->get_all_rows(TBL_COMPANY, "*", array('id' => 1));
        $this->dataModule['footertag'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 7)); //footer contact tags

        echo view('termsandpolicy/index.php',$this->dataModule);
    }
}
