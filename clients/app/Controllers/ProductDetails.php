<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class ProductDetails extends MyController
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
        $id = $this->request->getGet('id');
        $this->dataModule['controller'] = $this; 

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
        $this->dataModule['news'] = $model->get_all_rows(TBL_NEWS, "*" );
        $this->dataModule['achivements'] = $model->get_all_rows(TBL_ACHIVEMENTS, "*" ,array('status' => 1));
        $this->dataModule['whychooseus'] = $model->get_all_rows(TBL_WHYCHOOSEUS, "*" ,array('status' => 1));
        $this->dataModule['company'] = $model->get_all_rows(TBL_COMPANY, "*", array('id' => 1));
        $this->dataModule['progress_feature'] = $model->get_all_rows(TBL_PROGRESS_FEATURE, "*" );
        $this->dataModule['template'] = $model->get_all_rows(TBL_TEMPLATE, "*" );
        $this->dataModule['points'] = $model->get_all_rows(TBL_CHECKPOINTS, "*" ,array('status' => 1));
        $this->dataModule['policy'] = $model->get_all_rows(TBL_POLICY, "*" );
        $this->dataModule['sub1'] = $model->get_all_rows(TBL_SUBJECT1, "*" );
        $this->dataModule['sub2'] = $model->get_all_rows(TBL_SUBJECT2, "*");
        $this->dataModule['about'] = $model->get_all_rows(TBL_ABOUT_US, "*",array('id' => 1) );
        $this->dataModule['mission'] = $model->get_all_rows(TBL_ABOUT_US, "*",array('id' => 2) );
        $this->dataModule['vission'] = $model->get_all_rows(TBL_ABOUT_US, "*",array('id' => 3) );
        $this->dataModule['value'] = $model->get_all_rows(TBL_ABOUT_US, "*",array('id' => 4) );
        $this->dataModule['footertag'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 7)); //footer contact tags

      
        $this->dataModule['category'] = $model->get_all_rows(TBL_CATEGORY, "*" ,array('status' => 1));

        $join = array(
            TBL_CATEGORY . ' as cp' => 'cp.id = bt.category_id',
        );
        $whereConditions = array(
            'cp.status' => 1, 
            'bt.status' => 1,
            'bt.id ' => $id
        );
        $this->dataModule['gallery'] = $model->get_all_rows(TBL_GALLARY . ' as bt', ' bt.* ,cp.name as category_name', $whereConditions, $join);


        $product = json_encode( $this->dataModule['gallery']);
        $product2 = json_decode($product);
        $categoryId = $product2[0]->category_id;
      //  return json_encode($categoryId);
        
         //return json_encode($categoryId);
      $whereConditions = array(
        'cp.status' => 1, 
        'bt.status' => 1,
        'bt.id !=' => $id,
        'bt.category_id ' => $categoryId,
      );
      $this->dataModule['productmore'] = $model->get_all_rows(TBL_GALLARY . ' as bt', ' bt.* ,cp.name as category_name', $whereConditions, $join);

    
       //return json_encode( $this->dataModule['productmore']);
        echo view('productdetails/index',$this->dataModule );
    }

    
}
