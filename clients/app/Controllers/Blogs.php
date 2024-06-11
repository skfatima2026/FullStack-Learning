<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Blogs extends MyController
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
        // return json_encode($id);
        $this->dataModule['footertag'] = $model->get_all_rows(TBL_TEMPLATE, "*", array('id' => 7)); //footer contact tags

        $this->dataModule['admin'] = $model->get_all_rows(TBL_ADMIN, "*", array('status' => 1));
        $this->dataModule['contact_us'] = $model->get_all_rows(TBL_CONTACT_US, "*", array('status' => 1));

        $this->dataModule['company'] = $model->get_all_rows(TBL_COMPANY, "*", array('id' => 1));

        $this->dataModule['blogcategory'] = $model->get_all_rows(TBL_BLOG_CATEGORY, "*", array('status' => 1));

        $join = array(
            TBL_BLOG_CATEGORY . ' as bcat' => 'bcat.id = bl.category_id',
        );

        $whereConditions = array(
            'bcat.status' => 1,
            'bl.status' => 1,
            'bl.id' => $id,
        );

        $this->dataModule['blog'] = $model->get_all_rows(
            TBL_BLOGS . ' as bl',
            'bl.*, bcat.name as category_name',
            $whereConditions,
            $join
        );


        $blog = json_encode( $this->dataModule['blog']);
        $blog2 = json_decode($blog);
        //$categoryId = $blog2[0]->category_id;

        $join = array(
            TBL_BLOG_CATEGORY . ' as bcat' => 'bcat.id = bl.category_id',
        );

        $whereConditions = array(
            'bcat.status' => 1,
            'bl.status' => 1,
            'bl.id != ' => $id,
        );

        $this->dataModule['blogs'] = $model->get_all_rows(
            TBL_BLOGS . ' as bl',
            'bl.*, bcat.name as category_name',
            $whereConditions,
            $join
        );

        $blog = json_encode( $this->dataModule['blog']);
        $blog2 = json_decode($blog);
        $categoryId = $blog2[0]->category_id;

        $join = array(
            TBL_BLOG_CATEGORY . ' as bcat' => 'bcat.id = bl.category_id',
        );

        $whereConditions = array(
            'bcat.status' => 1,
            'bl.status' => 1,
            'bl.id != ' => $id,
            'bl.category_id ' => $categoryId,
        );

        $this->dataModule['realted_blog'] = $model->get_all_rows(
            TBL_BLOGS . ' as bl',
            'bl.*, bcat.name as category_name',
            $whereConditions,
            $join
        );

       // return json_encode($this->dataModule['realted_blog']);

        echo view('blogs/index', $this->dataModule);
    }
}
