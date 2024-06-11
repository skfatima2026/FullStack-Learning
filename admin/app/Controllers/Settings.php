<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Settings extends MyController
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
		$this->utc_time = date('Y-m-d H:i:s');
		$this->utc_date = date('Y-m-d');
        $model=new Sitefunction();
        $this->dataModule = array();
        $this->dataModule['controller'] = $this;
        $this->dataModule["settings"]=$model->get_single_row(TBL_SETTINGS, '*', array());
    }

    public function index()
    {
         $model=new Sitefunction();
         $model->protect(false);
         $data=array();
        
        echo view('settings/index.php',$this->dataModule);
    }
    public function demo()
    {
         $model=new Sitefunction();
         $model->protect(false);
         $data=array();
        
        echo json_encode($this->dataModule["settings"]);
    }

    public function edit()
    {
        $model=new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        if ($postData && !empty($postData)) {
            //id, project_name, sms_api, payment_api1, payment_api2, payment_api3, fcm_key, smtp_email, smtp_password, smtp_port, status, created, updated
            
            

                $data_array['project_name'] = $this->request->getPost('project_name');
                $data_array['sms_api'] = $this->request->getPost('sms_api');
                $data_array['payment_api1'] = $this->request->getPost('payment_api1');
                $data_array['payment_api2'] = $this->request->getPost('payment_api2');
                $data_array['payment_api3'] = $this->request->getPost('payment_api3');
                $data_array['fcm_key'] = $this->request->getPost('fcm_key');
                $data_array['smtp_email'] = $this->request->getPost('smtp_email');
                $data_array['smtp_password'] = $this->request->getPost('smtp_password');
                $data_array['smtp_port'] = $this->request->getPost('smtp_port');
                $data_array['updated'] = $this->utc_time;

                if ($model->update_data(TBL_SETTINGS, $data_array, array('id' => 1))) {
                    
                    
                    return redirect()->to(SETTINGS_PATH);
                } else {
                    //$this->session->set_flashdata('error', 'Error! Try again!!!');
                }
            
        }
        echo view('settings/edit', $this->dataModule);
    }

    public function viewrights(){
        echo view('settings/viewrights',$this->dataModule);
    }
    
    
}