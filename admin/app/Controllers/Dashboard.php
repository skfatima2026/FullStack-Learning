<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Dashboard extends MyController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->checkLogin();
        $this->dataModule['controller'] = $this; 
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['carousel'] = $model->get_all_rows(TBL_CAROUSEL_DESIGN, "*");
        echo view('sitesetting/carouselindex', $this->dataModule);
    
      // echo view('dashboard/index.php',$this->dataModule);
    }
}