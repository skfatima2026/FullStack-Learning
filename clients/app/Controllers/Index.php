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
        $this->utc_time = date('Y-m-d H:i');
        $this->utc_date = date('Y-m-d');
        $this->dataModule = array();
        $this->dataModule['controller'] = $this;
    }   
    
    public function index()
    {   
        
        $model = new Sitefunction();
        $model->protect(false);        
        $this->dataModule['admin'] = $model->get_all_rows(TBL_ADMIN, "*", array('status' => 1));
        $this->dataModule['contact_us'] = $model->get_all_rows(TBL_CONTACT_US, "*", array('status' => 1));
        $this->dataModule['testimonials'] = $model->get_all_rows(TBL_TESTIMONIALS, "*", array('status' => 1));
        $this->dataModule['carousel'] = $model->get_all_rows(TBL_CAROUSEL_DESIGN, "*", array('status' => 1));
        $this->dataModule['features'] = $model->get_all_rows(TBL_FEATURED_SERVICES, "*", array('status' => 1));
        $this->dataModule['tabfeatures'] = $model->get_all_rows(TBL_FEATURES, "*", array('status' => 1));
        $this->dataModule['aboutus'] = $model->get_all_rows(TBL_ABOUT_US, "*");       
        $this->dataModule['top_services'] = $model->get_all_rows(TBL_TOP_SERVICES, "*",array('status' => 1));
        $this->dataModule['calltoaction'] = $model->get_all_rows(TBL_CALL_TO_ACTION, "*");
        $this->dataModule['faq'] = $model->get_all_rows(TBL_FAQ, "*", array('status' => 1));
        $this->dataModule['client_reviews'] = $model->get_all_rows(TBL_CLIENT_REVIEWS, "*", array('status' => 1));
        $this->dataModule['team'] = $model->get_all_rows(TBL_TEAM, "*",array('status'=>1));
        $this->dataModule['askedquestion'] = $model->get_all_rows(TBL_FREQUENTLY_ASKED_QUESTION, "*", array('status' => 1));
        $this->dataModule['askedquestiontitle'] = $model->get_all_rows(TBL_FREQUENTLY_ASKED_QUESTION_TITLE, "*");
        $this->dataModule['teamtitle'] = $model->get_all_rows(TBL_TEAM_TITLE, "*");
        $this->dataModule['progress_feature'] = $model->get_all_rows(TBL_PROGRESS_FEATURE, "*" ,array('status' => 1));
        $this->dataModule['brand'] = $model->get_all_rows(TBL_BRAND, "*" ,array('status' => 1));
        $this->dataModule['fact'] = $model->get_all_rows(TBL_FACT, "*" ,array('status' => 1));
        $this->dataModule['news'] = $model->get_all_rows(TBL_NEWS, "*" ,array('status' => 1));
        $this->dataModule['achivements'] = $model->get_all_rows(TBL_ACHIVEMENTS, "*" ,array('status' => 1));
        $this->dataModule['whychooseus'] = $model->get_all_rows(TBL_WHYCHOOSEUS, "*" ,array('status' => 1));
        $this->dataModule['company'] = $model->get_all_rows(TBL_COMPANY, "*", array('id' => 1));
        $this->dataModule['progress_feature'] = $model->get_all_rows(TBL_PROGRESS_FEATURE, "*" );
        $this->dataModule['template'] = $model->get_all_rows(TBL_TEMPLATE, "*" ,array('id'=>1));
        $this->dataModule['points'] = $model->get_all_rows(TBL_CHECKPOINTS, "*" ,array('status' => 1));
        $this->dataModule['policy'] = $model->get_all_rows(TBL_POLICY, "*" );
        $this->dataModule['about'] = $model->get_all_rows(TBL_ABOUT_US, "*" );
        $this->dataModule['tagw'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 2));
        $this->dataModule['tagt'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 3));
        $this->dataModule['tagp'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 4));
        $this->dataModule['tagteam'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 5));
        $this->dataModule['tagn'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 6));
        $this->dataModule['footertag'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 7)); //footer contact tags
        $this->dataModule['servicetag'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 8));   //service tag

        $this->dataModule['contactformtags'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 9)); //contact form
        $this->dataModule['brandassociation'] = $model->get_all_rows(TBL_BRAND_ASSOCIATION, "*", array('status' => 1)); //contact form

        //echo view('index/index-2', $this->dataModule);
        echo view('index/index', $this->dataModule);

    }


    public function contact()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postdata = $this->request->getJson();
        $emailRegex = "/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/";
        $email = $postdata->email;
        //return json_encode($postdata);

        $data = array(
            'name' =>  $postdata->name,
            'email' =>  $postdata->email,
            'mobile' =>  $postdata->mobile,
            'description' =>  $postdata->description,
            'created' => $this->utc_time
        );
        return json_encode($data);
        $result = $model->insert_data(TBL_USER, $data);
        $name = $postdata->name;
        $mobile = $postdata->mobile;
        $description = $postdata->description;

     
        if ($email != '') {
            if (preg_match($emailRegex, $email)) {
                $body = 'Contact Details. <br> <br> <b>Name: </b>' . $postdata->name . '<br> <b>Email: </b>' . $email . '<br> <b>Title: </b> ' . $mobile . '<br> <b>Message: </b>' . $description;
                if ($this->sendMail('snehasyadav15@gmail.com', "Contact Details", $body)) {
                    return "success";
                } else {
                    return "Email failed to send";
                }
            } else {
                return "Please enter valid email ID";
            }
        } else {
            return "Please Enter Email";
        }
         return json_encode($postdata);
    }






    public function blog_details()
    {
        $model = new Sitefunction();
        $model->protect(false);
        //    return json_encode("hello");
        // $this->dataModule['blog'] = $model->get_all_rows(TBL_BLOG, "*");
        echo view('index/blog_details', $this->dataModule);
    }
    public function portfolio_details($id)
    {

        $model = new Sitefunction();
        $model->protect(false);
        //    return json_encode("hello");
        // $this->dataModule['blog'] = $model->get_all_rows(TBL_BLOG, "*");
        $this->dataModule['portfolio'] = $model->get_all_rows(TBL_PORTFOLIO_IMAGES, "*", array('id' => $id));
        //   return json_encode($this->dataModule['portfolio']);
        echo view('index/displayportfolio', $this->dataModule);
    }

    public function client($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['client'] = $model->get_all_rows(TBL_CLIENT_REVIEWS, "*", array('id' => $id));
        echo view('index/firstclientreview', $this->dataModule);
    }

    public function about()
    {
       // echo view('about/index', $this->dataModule);
       return redirect()->to(ABOUT_PATH);

    }

   public function adduserdetails()
   {
    $model = new Sitefunction();
    $model->protect(false);
    $postData = $this->request->getPost();
    $emailRegex = "/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/";

    $data = array(
        'name' =>  $postData['name'],
        'email' => $postData['email'],
        'mobile' => $postData['mobile'],
        'description' => $postData['description'],
        'created' => $this->utc_time,
    );
   
    if ($data['email'] != '') {
        if (preg_match($emailRegex, $data['email'])) {
            $body = 'Welcome';
            if ($this->sendMail('snehasyadav15@gmail.com', "Contact Details", $body)) {
                return "success";
            } else {
                return "Email failed to send";
            }
        } else {
            return "Please enter valid email ID";
        }
    } else {
        return "Please Enter Email";
    }
    $result = $model->insert_data(TBL_USER, $data);
   }


   



}
