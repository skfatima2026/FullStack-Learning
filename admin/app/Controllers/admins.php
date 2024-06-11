<?php
namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Admins extends MyController
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
		$this->utc_time = date('Y-m-d H:i:s');
		$this->utc_date = date('Y-m-d');
        $this->dataModule=array();
        $this->dataModule['controller'] = $this;
    }

    public function index()
    {
        $model=new Sitefunction();
        $admin = $model->get_all_rows(TBL_ADMIN, "*");
         $this->dataModule['admin'] = $admin;   
        echo view('admins/index',$this->dataModule);
    }

    public function add()
    {
                $model=new Sitefunction();
                $model->protect(false);
                $data_array=array();
                $postData = $this->request->getPost();
                if(!empty($postData)){
                    $email = $this->request->getPost('admin_email');
                    $contact = $this->request ->getPost('admin_contact');
                   // print_r("Before call");
                    $admin_find = $model->get_single_row(TBL_ADMIN, "*",array("admin_email"=>$email));
                   // print_r("After call");
                   
                    $model1=new Sitefunction();
                    $model1->protect(false);
                    $admin_ = $model1->get_single_row(TBL_ADMIN, "*", array('admin_contact' => $this->request->getPost('admin_contact')), array(), array(), '', 'LEFT', array(), '', array('admin_contact' => $this->request->getPost('admin_contact')), array());
                    
                if (empty($admin_find || $admin_)){
                 
                      /* echo '<script>
                        alert("$admin_find");
                        </script>';*/
                        //id, admin_email, admin_contact, admin_password, is_sub_admin, status, created, updated
                        //$data_array['admin_name'] = $this->input->post('admin_name');
                        $data_array['admin_name'] = $this->request->getPost('admin_name');
                        $data_array['admin_email'] = $this->request->getPost('admin_email');
                        $data_array['admin_contact'] = $this->request->getPost('admin_contact');
                        $password = $this->encrypt_password($this->request->getPost('admin_password'));
                        $data_array['admin_password'] = $password;
                       
                        $data_array['status'] = 1;
                        $data_array['created'] = $this->utc_time;
                        $data_array['updated'] = $this->utc_time;
    
                        if ($model->insert_data(TBL_ADMIN, $data_array)) {
                                 $action =   $this->session->get('admin_name'). " Added New Admin  ".$this->request->getPost('admin_name');
                                $this->addMemberlog($action);
                                //$this->session->set_flashdata('success', 'Admin added successfully.');
                             return redirect()->to(ADMIN_PATH);
                            // return redirect()->to("http://localhost:8081/ci_project_template/user/display");
                              
                        } else {
                          echo "return";
                        }
                    
                 }
                else
                {
                   
                    echo '<script>
                    alert("Admin already exit");
                    </script>';
                }
                }
                    echo view('admins/add',$this->dataModule);
                
    }

    public function edit($id)
    {
        
        $postData = $this->request->getPost();
        $model=new Sitefunction();
        $model->protect(false);
        $data_array=array();
        $this->dataModule['results'] = $model->get_single_row(TBL_ADMIN, '*', array('id' => $id));
        $admin = $model->get_single_row(TBL_ADMIN, "*", array('id'=>$id));
        if ($postData && !empty($postData)) {
            

                $data_array = array(
                 
                    'admin_contact' => $this->request->getPost('admin_contact'),
                    'admin_email' => $this->request->getPost('admin_email'),
                    'updated' => $this->utc_time
                );

                if ($model->update_data(TBL_ADMIN, $data_array, array('id' => $id))) {
                    
                    $action =$this->session->get('admin_name')." Updated Details Of ".$admin['admin_name'];
                    $this->addMemberlog($action);
                    return redirect()->to(ADMIN_PATH);
                }
            
        }
        echo view('admins/edit',$this->dataModule);
    }
    public function editprofile()
    {
        $model=new Sitefunction();
        $model->protect(false);
        $data_array=array();
        $id=$this->session->get("admin_id");
         $this->dataModule['results'] = $model->get_single_row(TBL_ADMIN, '*', array('id' => $id));
         $admin = $model->get_single_row(TBL_ADMIN, "*", array('id'=>$id));
        $postData = $this->request->getPost();
        if ($postData && !empty($postData)) {
            
                $name=$this->request->getPost('admin_name');
                $data_array = array(
                    
                    'admin_contact' => $this->request->getPost('admin_contact'),
                    'admin_email' => $this->request->getPost('admin_email'),
                    'updated' => $this->utc_time
                );
                if ($model->update_data(TBL_ADMIN, $data_array, array('id' => $id))) {
                    $action =   $this->session->get('admin_name'). " Updated Profile Details Of ".$admin['admin_name'];
                    $this->addMemberlog($action);
                    return redirect()->to(ADMIN_PATH."/profile");
                } 
           
        }
        echo view('admins/editprofile',  $this->dataModule);
    }
    public function delete()
    {
        $model=new Sitefunction();
        $model->protect(false);
        $model->delete(TBL_ADMIN, array('id' => $this->request->getPost('id')));
    }

    public function deleteMultiple()
    {
        $model=new Sitefunction();
        $model->protect(false);
        $ids = $this->request->getPost('id');

        foreach ($ids as $id) {
            $model->delete(TBL_ADMIN, array('id' => $id));
        }
    }

    
    public function change_visibility()
    {
        $model=new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_ADMIN, $data_array,  array('id' => $this->request->getPost('id')));
        $name=$this->Sitefunction->get_single_row(TBL_ADMIN,'admin_name',array('id'=> $this->request->getPost('id')));
        $stat="";
        if(trim($this->request->get_post('visibility'))==1){
            $stat="Available";
        }
        else{
            $stat="Unavailable";
        }       
        $action="Admin ".$name["admin_name"]." Status Change to ".$stat;
        $this->addMemberlog($action);

        
    }
    public function profile()
    {
        $model=new Sitefunction();
        $model->protect(false);
        $id = $this->session->get('admin_id');
        $this->dataModule['admin'] = $model->get_single_row(TBL_ADMIN, '*', array('id' => $id));
        echo view('admins/profile', $this->dataModule);
    }

    public function forget_password()
    {
        echo view('admins/forget_password');
    }


    public function change_password()
    {
        $model=new Sitefunction();
        $model->protect(false);
        $post = $this->request->getPost();
        if (!empty($post)) {
            $password = $this->request->getPost("newpassword");
            $confirmpassword = $this->request->getPost("confirmpassword");

            if ($password == $confirmpassword) {

                $password = $this->encrypt_password($password);

                if ($model->update_data(TBL_ADMIN, array('admin_password' => $password), array('id' => $this->session->get('admin_id')))) {
                    return redirect()->to(LOGIN_PATH);
                }
            } else {
                $this->dataModule['error_message'] = 'New Password and Confirm Password doesn`t match!';
            }
        }
        echo view('admins/change_password', $this->dataModule);
    }
}