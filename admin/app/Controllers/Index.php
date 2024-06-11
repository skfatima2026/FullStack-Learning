<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Index extends MyController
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
        return redirect()->to(LOGIN_PATH);
    }
}