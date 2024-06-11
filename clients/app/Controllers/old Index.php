<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Index extends MyController
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        $this->utc_time = date('Y-m-d H:i:s');
        $this->utc_date = date('Y-m-d');
        $this->dataModule = array();
        $this->dataModule['controller'] = $this;
    }

    public function index()
    {
        $requestData = $this->request->getJson();
        if($requestData){
            $data = $this->contactus();
            return $this->respond($data);
        }
        $model = new Sitefunction();
        $this->dataModule["clients"] = count($model->get_all_rows(TBL_CLIENT_COMPANIES, "id"));
        $model = new Sitefunction();
        $this->dataModule["tools"] = count($model->get_all_rows(TBL_TOOLS, "id"));
        $model = new Sitefunction();
        $this->dataModule["vendorcompanies"] = count($model->get_all_rows(TBL_VENDOR_COMPANIES, "id"));
        $model = new Sitefunction();
        $this->dataModule["enquiry"] = count($model->get_all_rows(TBL_ENQUIRY, "id"));
        $model = new Sitefunction();
        $this->dataModule['project'] = $model->get_single_row(TBL_MASTER_SETTINGS, '*', array('id' => 1));

        // $model = new Sitefunction();
        // $this->dataModule['memberDetails'] = $model->get_all_rows(TBL_MEMBERS, '*', array('status' => 1));
        $model = new Sitefunction();
        $join = array(
            TBL_MEMBERS_TYPE . ' as mt' => 'mt.id=m.member_id'
        );
        $this->dataModule['memberDetails'] = $model->get_all_rows(TBL_MEMBERS . ' as m', 'm.member_name,m.member_email,mt.member_name as member', array('m.status' => 1), $join);

        echo view('index/index',  $this->dataModule);
    }

    public function fetch()
    {
        $images = $this->fetchImage();
        // print_r(json_encode($images));
    }
    public function contactus()
    {
        
        
        $requestData = $this->request->getJson();
        $name = $requestData->name;
        $email = $requestData->email;
        $phone = $requestData->phone;

        $msg = $requestData->note;
        if (!empty($name) && !empty($email) && !empty($phone) && !empty($msg)) {
            if (preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $email)) {
                if (preg_match("/^[a-zA-Z-' ]*$/", $name)) {
                    if (preg_match('/^(?:[+0]9)?[0-9]{5,14}$/', $phone)) {
                        $model = new Sitefunction();
                        $model->protect(false);
                        $data_array = array();
                        $data_array['contactus_name'] = $name;
                        $data_array['contactus_email'] = $email;
                        $data_array['contactus_phone'] = $phone;
                        $data_array['message'] = $msg;
                        $data_array['status'] = 1;
                        $data_array['created'] = $this->utc_time;
                        $data_array['updated'] = $this->utc_time;
                        $this->sendMail('sbhegade@daylaprecision.com', 'Contact Details', $email, $phone ,$msg);
                        if ($model->insert_data(TBL_CONTACT_US, $data_array)) {
                            return '1';
                        }
                    } else {
                        $this->session->setFlashdata('formError', 'Please Enter Valid Phone Number');
                        return "Please Enter Valid Phone Number";
                    }
                } else {
                    $this->session->setFlashdata('formError', 'Please Enter Valid Name');
                    return "Please Enter Valid Name";
                }
            } else {
                $this->session->setFlashdata('formError', 'Please Enter Valid Email Address');
                return "Please Enter Valid Email Address";
            }
        } else {
            $this->session->setFlashdata('formError', 'All Fields Required');
            return "All Fields Required";
        }
    }
}
