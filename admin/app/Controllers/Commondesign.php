<?php

namespace App\Controllers;

use App\Core\MyController;
use App\Models\Sitefunction;

class Commondesign extends MyController
{
    public function __construct()
    {

        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        $this->utc_time = date('Y-m-d H:i');
        $this->utc_date = date('Y-m-d');
        $this->dataModule = array();
        $this->dataModule['controller'] = $this;
        $this->session = \Config\Services::session();

    }
    public function index()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['carousel'] = $model->get_all_rows(TBL_CAROUSEL_DESIGN, "*");
        echo view('sitesetting/carouselindex', $this->dataModule);
    }

     
    public function addcarousel()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addcarousel', $this->dataModule);
    }

    public function addbrand()
    {
        $model = new Sitefunction();
        $model->protect(false);
        
        echo view('sitesetting/addbrand', $this->dataModule);
    }

    public function addassociation()
    {
        $model = new Sitefunction();
        $model->protect(false);
        
        echo view('sitesetting/addassociation', $this->dataModule);
    }

    public function updatedesign()
   {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' =>  $postData['title'],
            'sub_title' => $postData['sub_title'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );
        
            if (isset($_FILES['image']) && !empty($_FILES['image'])) {
                $randdom = round(microtime(time() * 1000)) . rand(000, 999);
                $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
                $file_name1 = $randdom . '.' . $file_extension;
                if ($_FILES['image']["error"] <= 0) {
                    move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'carousel/' . $file_name1);
                    $data['file_url'] = $file_name1;
                } else {
    // //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
                }
            }
       

        // return json_encode($data);
        $result = $model->insert_data(TBL_CAROUSEL_DESIGN, $data);
        //return json_encode($result);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH);
    }
    public function editcarouselsetting($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['carousel'] =  $model->get_all_rows(TBL_CAROUSEL_DESIGN, "*", array('id' => $id));
        echo view('sitesetting/carouselsetting', $this->dataModule);
    }

    public function updatecarouselsetting($id)
    {
        // return json_encode();
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        // return json_encode($postData);
        $data = array(
            'title' =>  $postData['title'],
            'sub_title' => $postData['sub_title'],
            'updated' => $this->utc_time
        );
       
            if (isset($_FILES['image']) && !empty($_FILES['image'])) {
                $randdom = round(microtime(time() * 1000)) . rand(000, 999);
                $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
                $file_name1 = $randdom . '.' . $file_extension;
                if ($_FILES['image']["error"] <= 0) {
                    move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'carousel/' . $file_name1);
                    $data['file_url'] = $file_name1;
                } else {
    // //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
                }
            }
      


        // return json_encode($data);
        $result = $model->update_data(TBL_CAROUSEL_DESIGN, $data, array('id' => $id));
        //return json_encode($result);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH);
    }
    public function addservice()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addservices', $this->dataModule);
    }

    public function addfeatureview()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addfeature', $this->dataModule);
    }
    
    public function insightandtrends()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['features'] =  $model->get_all_rows(TBL_NEWS, "*");
        echo view('sitesetting/viewinsightandtrends', $this->dataModule);
    }
    

    public function addinsightandtrends()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addinsightandtrends', $this->dataModule);
    }

    public function insightandtrendsadd()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' =>  $postData['title'],
            'date' => $postData['date'],
            'description' => $postData['description'],
            'image' => '',
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'news/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
//   $this->session->setFlashdata('error', 'Error! Try again!!!');
            }
        }
        $result = $model->insert_data(TBL_NEWS, $data);
        return redirect()->to(COMMON_DESIGN_PATH . '/insightandtrends');
    }



    public function editinsightandtrends($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['trends'] =  $model->get_single_row(TBL_NEWS, "*", array('id' => $id));
        echo view('sitesetting/updateinsightandtrends', $this->dataModule);
    }


    public function change_visibility_insightandtrends()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_NEWS, $data_array,  array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }
    public function change_visibility_about()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_ABOUT_US, $data_array,  array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_Post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }
    
   
    public function change_visibility_point()
    {
        
            $model = new Sitefunction();
            $model->protect(false);
            $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
            $model->update_data(TBL_CHECKPOINTS, $data_array,  array('id' => $this->request->getPost('id')));
            //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
            $stat = "";
            if (trim($this->request->get_post('visibility')) == 1) {
                $stat = "Available";
            } else {
                $stat = "Unavailable";
            }
        
    }



    public function editfeatureview($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['feature'] =  $model->get_all_rows(TBL_FEATURES, "*", array('id' => $id));
        echo view('sitesetting/features', $this->dataModule);
    }

     
    

    public function addservicefeatures()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' =>  $postData['title'],
            'description' => $postData['description'],
            'subtitle' => $postData['subtitle'],
            'image' => '',
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
        
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'services/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
            // print_r($data);
            // return ;
        }
        $result = $model->insert_data(TBL_FEATURED_SERVICES, $data);
      //   $this->session->setFlashdataa('success_message', 'featured Services added  Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/featuressetting');
    }               




    public function featureadd()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' =>  $postData['title'],
            'sub_title' => $postData['sub_title'],
            'description' => $postData['description'],
            'icon' => $postData['icon'],
            'iconcolor' => $postData['iconcolor'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'features/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->insert_data(TBL_FEATURES, $data);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/features');
    }
    

    public function updatebranddata($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
       $data = array(
           'image' => '',
           'status' => 1,
           'name' =>  $postData['name'],

           'updated' => $this->utc_time
       );

       $this->dataModule['brand'] =  $model->get_single_row(TBL_BRAND,"*",$where = array('id' => $id));
       $preimage= $this->dataModule['brand'] ;
       $old_image =$preimage['image'];

       if (isset($_FILES['image']) && !empty($_FILES['image'])) {
           $randdom = round(microtime(time() * 1000)) . rand(000, 999);
           $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
           $file_name1 = $randdom . '.' . $file_extension;
           if ($_FILES['image']["error"] <= 0) {
               move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'brand/' . $file_name1);
               $data['image'] = $file_name1;
           } else {
               $data['image'] = $old_image;
             //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
           }
       }
  
       $result = $model->update_data(TBL_BRAND, $data, array('id' => $id));
     //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/viewbrand');

    }


    public function updateassociation($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
       $data = array(
           'image' => '',
           'name' =>  $postData['name'],
           'status' => 1,
           'updated' => $this->utc_time
       );

       $this->dataModule['association'] =  $model->get_single_row(TBL_BRAND_ASSOCIATION,"*",$where = array('id' => $id));
       $preimage= $this->dataModule['association'] ;
       $old_image =$preimage['image'];

       if (isset($_FILES['image']) && !empty($_FILES['image'])) {
           $randdom = round(microtime(time() * 1000)) . rand(000, 999);
           $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
           $file_name1 = $randdom . '.' . $file_extension;
           if ($_FILES['image']["error"] <= 0) {
               move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'brandassociation/' . $file_name1);
               $data['image'] = $file_name1;
           } else {
               $data['image'] = $old_image;
             //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
           }
       }
  
       $result = $model->update_data(TBL_BRAND, $data, array('id' => $id));
       return redirect()->to(COMMON_DESIGN_PATH . '/viewbrandassociation');

    }
     public function addbrandData()
     {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'image' => '',
            'status' => 1,
            'name' => $postData['name'],
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
           
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'brand/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
           
        }
        $result = $model->insert_data(TBL_BRAND, $data);
        //return json_encode($result);
          
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/viewbrand');

     }


     public function updateinsightandtrends($id)
     {

        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' =>  $postData['title'],
            'date' => $postData['date'],
            'description' => $postData['description'],
            'image' => '',
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );
       $this->dataModule['features'] =  $model->get_single_row(TBL_NEWS,"*");
       $preimage=  $this->dataModule['features'] ;

         //return json_encode($preimage['image']);
          $old_image =$preimage['image'];

        if (isset($_FILES['image']) && !empty($_FILES['image'])) 
        {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) 
            {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'news/' . $file_name1);
                $data['image'] = $file_name1;
            } else 
            {
                $data['image'] = $old_image;
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
            //return json_encode($data);
        }
        
        $result = $model->update_data(TBL_NEWS, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'Portfolio Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/insightandtrends');  
      }
  

     public function viewbrand()
     {
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['features'] =  $model->get_all_rows(TBL_BRAND, "*");
         echo view('sitesetting/viewbrand', $this->dataModule);
     }
     
     public function viewbrandassociation()
     {
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['associations'] =  $model->get_all_rows(TBL_BRAND_ASSOCIATION, "*");
         echo view('sitesetting/viewbrandassociation', $this->dataModule);
     }
    //  public function editgallary($id)
    //  {
    //      $model = new Sitefunction();
    //      $model->protect(false);
    //      $this->dataModule['gallary'] =  $model->get_single_row(TBL_GALLARY, "*", array('id' => $id));
    //      $this->dataModule['gallary'] =  $model->get_single_row(TBL_GALLARY, "*", array('id' => $id));
    //      echo view('sitesetting/updategallary', $this->dataModule);
    //  }


     public function editgallary($id)
     {
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['category'] =  $model->get_all_rows(TBL_CATEGORY, "*", array('status' => 1));
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['gallary'] =  $model->get_single_row(TBL_GALLARY, "*", array('id' => $id));
        //  $model->protect(false);
        //  $this->dataModule['sub1'] =  $model->get_all_rows(TBL_METHOD1, "*", array('image_id' => $id));  
        //  $model->protect(false);
        //  $this->dataModule['sub2'] =  $model->get_all_rows(TBL_METHOD2, "*", array('image_id' => $id));    

         echo view('sitesetting/updategallary', $this->dataModule);
     }
     
     public function editassociation($id)
     {
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['association'] =  $model->get_single_row(TBL_BRAND_ASSOCIATION, "*", array('id' => $id));
         echo view('sitesetting/editassociation', $this->dataModule);
     }
    
     public function editbrand($id)
     {
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['brand'] =  $model->get_single_row(TBL_BRAND, "*", array('id' => $id));
         echo view('sitesetting/updatebrand', $this->dataModule);
     }

     public function editaboutus($id)
     {
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['aboutus'] = $model->get_all_rows(TBL_ABOUT_US, "*",array('id' => $id));
         echo view('sitesetting/aboutus', $this->dataModule);
     }
     public function updatehistory()
     {
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['aboutus'] = $model->get_all_rows(TBL_ABOUT_US, "*",array('id' => 1));
         echo view('sitesetting/updatehistory', $this->dataModule);
     }
     
     public function  updategallary($id)
     {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'image' => '',
            'category_id' => $postData['category'],
            'status' => 1,
            'updated' => $this->utc_time
        );
       // return json_encode($data);
        $this->dataModule['faq'] =  $model->get_single_row(TBL_GALLARY,"*" ,$where = array('id' => $id));
        $preimage=  $this->dataModule['faq'] ;
        $old_image =$preimage['image'];

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'gallary/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
                $data['image'] = $old_image;

// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
   
        $result = $model->update_data(TBL_GALLARY, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'brand Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/gallary');
     
    }




    public function  updatebrand($id)
     {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'image' => '',
            'description'=>$postData['description'],
            'name' => $postData['name'],
            'category_id' => $postData['category'],
            'subtitle' => $postData['subtitle'],
            'item1' => $postData['item1'],
            'item2' => $postData['item2'],
            'item3' => $postData['item3'],
            'subitem1' => $postData['subtitle1'],
            'subitem2' => $postData['subtitle2'],
            'subitem3' => $postData['subtitle3'],
            'status' => 1,
            'updated' => $this->utc_time
        );
        $this->dataModule['brand'] =  $model->get_single_row(TBL_GALLARY,"*",$where = array('id' => $id));
        $preimage= $this->dataModule['brand'] ;
        $old_image =$preimage['image'];

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'gallary/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
                $data['image'] = $old_image;
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
   
        $result = $model->update_data(TBL_GALLARY, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'brand Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/gallary');
     }

    public function featureupdate($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' =>  $postData['title'],
            'sub_title' => $postData['sub_title'],
            'description' => $postData['description'],
            'icon' => $postData['icon'],
            'iconcolor' => $postData['iconcolor'],
            'updated' => $this->utc_time
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'features/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->update_data(TBL_FEATURES, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/features');
    }
    public function addfeatures()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' => $postData['title'],
            'image' => '',
            'description' => $postData['description'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
           
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'services/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
           
        }

        $result = $model->insert_data(TBL_FEATURED_SERVICES, $data);

      //   $this->session->setFlashdataa('success_message', 'Services added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/featuressetting');
    }     
    

    public function achievement()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['features'] = $model->get_all_rows(TBL_ACHIVEMENTS, "*");
        echo view('sitesetting/viewachievement', $this->dataModule);

    }

    public function addachivements()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addachievement', $this->dataModule);
    }

    public function achivementadd()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' => $postData['title'],
            'status' => 1,
            'icon' => $postData['icon'],
            'iconcolor' => $postData['iconcolor'],
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );

        $result = $model->insert_data(TBL_ACHIVEMENTS, $data);

      //   $this->session->setFlashdataa('success_message', 'achievement added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/achievement');

    }
    
   public function editachivements($id)
   {
    $model = new Sitefunction();
    $model->protect(false);
    $this->dataModule['achivements'] =  $model->get_single_row(TBL_ACHIVEMENTS, "*", array('id' => $id));
    echo view('sitesetting/updateachivements', $this->dataModule);
   }

   public function updateachivements($id)
   {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
       $data = [
               'title' => $postData['title'],
               'updated' => $this->utc_time
           ];
           $result = $model->update_data(TBL_ACHIVEMENTS, $data, ['id' => $id]);
         //   $this->session->setFlashdataa('success_message', 'Achievements Updated Successfully');
           return redirect()->to(COMMON_DESIGN_PATH . '/achievement');        
   }
   


  public function change_visibility_achivements()
  {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_ACHIVEMENTS, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }

  }

  public function  editwhychooseyoutagline($id)
  {
     $model = new Sitefunction();
     $model->protect(false);
     $postData = $this->request->getPost();
     //return json_encode($postData);
     $data = array(
         'title' => $postData['title'],
         'subtitle' => $postData['subtitle'],
         'status' => 1,
         'updated' => $this->utc_time
     );
     
     $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
   //   $this->session->setFlashdataa('success_message', 'why choose you Updated Successfully');
     return redirect()->to(COMMON_DESIGN_PATH . '/whychooseus');
  }



  public function whychooseus()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $this->dataModule['features'] = $model->get_all_rows(TBL_WHYCHOOSEUS, "*");
      echo view('sitesetting/viewwhychooseus', $this->dataModule);

  }

  public function updatewhychooseyoutagline()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $this->dataModule['tagw'] = $model->get_all_rows(TBL_TEMPLATE, "*" ,array('id'=>2));
      echo view('sitesetting/updatewhychooseyoutagline', $this->dataModule);
  }
  
  public function updateinsightandtrendstitle()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $this->dataModule['tagn'] = $model->get_all_rows(TBL_TEMPLATE, "*" ,array('id'=>6));
      echo view('sitesetting/updatenewstitle', $this->dataModule);
  }

  
  public function  updatewhychooseustagline($id)
  {
     $model = new Sitefunction();
     $model->protect(false);
     $postData = $this->request->getPost();
  
     $data = array(
          'id' => 2,
          'title' =>  $postData['title'],
          'subtitle' =>  $postData['subtitle'],
          'status' => 1,
          'updated_at' => $this->utc_time
     );
     $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
  
   //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
     return redirect()->to(COMMON_DESIGN_PATH . '/whychooseus');
    }


    public function  servicetaglines($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
    
       $data = array(
            'id' => 8,
            'title' =>  $postData['title'],
            'subtitle' =>  $postData['subtitle'],
            'status' => 1,
            'updated_at' => $this->utc_time
       );
       $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
    
     //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/featuressetting');
      }
  







  public function addwhychooseyou()
  {
      $model = new Sitefunction();
      $model->protect(false);
      echo view('sitesetting/addwhychooseyou', $this->dataModule);
  }


  public function whychooseyouaddData()
  {
    $model = new Sitefunction();
    $model->protect(false);
    $postData = $this->request->getPost();
    $data = array(
        'title' => $postData['title'],
        'subtitle' => $postData['subtitle'],
        'icon' => $postData['icon'],
        'iconcolor' => $postData['iconcolor'],
        'status' => 1,
        'created' => $this->utc_time,
        'updated' => $this->utc_time
    );

    $result = $model->insert_data(TBL_WHYCHOOSEUS, $data);

  //   $this->session->setFlashdataa('success_message', 'viewwhychooseus added Successfully');
    return redirect()->to(COMMON_DESIGN_PATH . '/whychooseus');
  }

  
  public function editwhychooseyou($id)
  {
      $model = new Sitefunction();
      $model->protect(false);
      $this->dataModule['why'] =  $model->get_single_row(TBL_WHYCHOOSEUS, "*", array('id' => $id));
      echo view('sitesetting/updatewhychooseyou', $this->dataModule);
  }
  
  public function  updatewhychooseyou($id)
     {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' => $postData['title'],
            'subtitle' => $postData['subtitle'],
            'icon' => $postData['icon'],
            'iconcolor' => $postData['iconcolor'],
            'status' => 1,
            'updated' => $this->utc_time
        );
        
        $result = $model->update_data(TBL_WHYCHOOSEUS, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'why choose you Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/whychooseus');
     }

  public function aboutmore()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $this->dataModule['features'] = $model->get_all_rows(TBL_ACHIVEMENTS, "*");

      echo view('sitesetting/viewachievement', $this->dataModule);

  }


  
  public function change_visibility_whychooseyou()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_WHYCHOOSEUS, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }


public function progressfeature()
{
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['features'] = $model->get_all_rows(TBL_PROGRESS_FEATURE, "*");
        echo view('sitesetting/featuredservicesindex', $this->dataModule);


}

    public function addfeaturedproject()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' => $postData['title'],
            'image' => $postData['image'],
            'description' => $postData['description'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );

        $result = $model->insert_data(TBL_FEATURED_SERVICES, $data);

      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/featuressetting');
    } 



    public function featuressetting()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['features'] = $model->get_all_rows(TBL_FEATURED_SERVICES, "*");
        echo view('sitesetting/featuredservicesindex', $this->dataModule);
        //print_r($this->dataModule['features'] );
    }


    public function servicetag()
    {
        $model = new Sitefunction();
        $model->protect(false);

        $this->dataModule['servicetag'] = $model->get_all_rows(TBL_TEMPLATE, "*",array('id'=>8));
        echo view('sitesetting/servicetag', $this->dataModule);
        //print_r($this->dataModule['features'] );
    }

    public function editfeaturedservices($id)
    {               
        $model = new Sitefunction();
        $model->protect(false);
        json_encode($id);
        $this->dataModule['features'] =  $model->get_single_row(TBL_FEATURED_SERVICES, "*", array('id' => $id));
        echo view('sitesetting/featuredservices', $this->dataModule);
    }
    public function aboutus()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['aboutus'] = $model->get_all_rows(TBL_ABOUT_US, "*",$where = array('id !=' => 1));
        //return json_encode($this->dataModule['aboutus']);
        echo view('sitesetting/viewaboutus', $this->dataModule);
    }
    public function topservices()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['topservices'] = $model->get_all_rows(TBL_TOP_SERVICES, "*");
        echo view('sitesetting/topservice', $this->dataModule);
    }

    public function calltoaction()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['calltoaction'] = $model->get_all_rows(TBL_CALL_TO_ACTION, "*");
        echo view('sitesetting/calltoaction', $this->dataModule);
    }

    public function faq()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['question'] = $model->get_all_rows(TBL_FREQUENTLY_ASKED_QUESTION, "*");
        echo view('sitesetting/askedquestionindex', $this->dataModule);
    }

    public function updatequestiontitleimage($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' =>  $postData['title'],
            'updated' => $this->utc_time
        );
        $result = $model->update_data(TBL_FREQUENTLY_ASKED_QUESTION_TITLE, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/faq');
    }
    public function updatequestionimage()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['title'] = $model->get_all_rows(TBL_FREQUENTLY_ASKED_QUESTION_TITLE, "*");
        echo view('sitesetting/askedquestionupdate', $this->dataModule);
    }
    public function editquestionanswer($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['faq'] = $model->get_all_rows(TBL_FREQUENTLY_ASKED_QUESTION, "*", array('id' => $id));
        echo view('sitesetting/askedquestion', $this->dataModule);
    }
    public function addquestion()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addtechnicalquestion', $this->dataModule);
    }

    public function addcategary()
    {
    $model = new Sitefunction();
    $model->protect(false);
    echo view('sitesetting/addpoints', $this->dataModule);
    }


    public function addtechnicalquestion()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'question' =>  $postData['question'],
            'answer' => $postData['answer'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );
        $result = $model->insert_data(TBL_FREQUENTLY_ASKED_QUESTION, $data);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/faq');
    }

    public function portfolio()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['portfolio'] = $model->get_all_rows(TBL_PORTFOLIO, "*");
        $this->dataModule['portfolio_images'] = $model->get_all_rows(TBL_PORTFOLIO_IMAGES, "*");
        //  return json_encode($this->dataModule['portfolio']);
        echo view('sitesetting/portfolio_index', $this->dataModule);
    }

    public function addportfolioimage()
    {
        $model = new Sitefunction();
        $model->protect(false);

        echo view('sitesetting/portfolio', $this->dataModule);
    }

    public function updateimages($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'type' => $postData['image_type'],
            'file_title' => $postData['title'],
            'file_description' => $postData['description'],
            'updated' => $this->utc_time
        );
        if ($postData['file_type'] == 1) {
            $data['file_type'] = $postData['file_type'];
            if (isset($_FILES['image']) && !empty($_FILES['image'])) {
                $randdom = round(microtime(time() * 1000)) . rand(000, 999);
                $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
                $file_name1 = $randdom . '.' . $file_extension;

                if ($_FILES['image']["error"] <= 0) {
                    move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'portfolio/' . $file_name1);
                    $data['file_url'] = $file_name1;
                } else {
    // //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
                }
            }
        } else {
            $data['file_type'] = $postData['file_type'];
            $data['file_url'] = $postData['video_url'];
        }
        $result = $model->update_data(TBL_PORTFOLIO_IMAGES, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'Portfolio Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/portfolio');
    }
    public function portfoliodescription()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['portfolio'] = $model->get_all_rows(TBL_PORTFOLIO, "*");
        echo view('sitesetting/portfolio_description', $this->dataModule);
    }

    public function teamtitle()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['teamtitle'] = $model->get_all_rows(TBL_TEMPLATE, "*",array('id' => 5));
        echo view('sitesetting/teamtitle', $this->dataModule);
    }

    public function updateteamtitle($id)
    {
        $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
    
       $data = array(
            'title' =>  $postData['title'],
            'subtitle' =>  $postData['subtitle'],
            'status' => 1,
            'updated_at' => $this->utc_time
       );
       $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
    
     //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/team');
    }
    public function updateportfoliodescription()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'description' => $postData['description'],
            'updated' => $this->utc_time
        );
        $result = $model->update_data(TBL_PORTFOLIO, $data, array('id' => 1));
      //   $this->session->setFlashdataa('success_message', 'Portfolio Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/portfoliodescription');
    }
    public function change_visibility_faq()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_FAQ, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }
    public function change_visibility_carousel()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_CAROUSEL_DESIGN, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }

    public function change_visibility_brand()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_BRAND, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }
    public function change_visibility_brand_association()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_BRAND_ASSOCIATION, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }
    public function change_visibility_gallary()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_GALLARY, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }


    public function change_visibility_category()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_CATEGORY, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }
    public function change_visibility_images()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_PORTFOLIO_IMAGES, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
        // $action = "Admin " . $name["admin_name"] . " Status Change to " . $stat;
        //  $this->addMemberlog($action);
    }

    public function change_visibility_insta()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('instagram_status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $update=$model->update_data(TBL_TEAM, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->getPost('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
        // $action = "Admin " . $name["admin_name"] . " Status Change to " . $stat;
        //  $this->addMemberlog($action);
    }
    public function change_visibility_facebook()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('facebook_status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_TEAM, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
        // $action = "Admin " . $name["admin_name"] . " Status Change to " . $stat;
        //  $this->addMemberlog($action);
    }
    public function change_visibility_twitter()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('twitter_status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_TEAM, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
        // $action = "Admin " . $name["admin_name"] . " Status Change to " . $stat;
        //  $this->addMemberlog($action);
    }

    public function change_visibility_linkedin()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('linkedin_status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_TEAM, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
        // $action = "Admin " . $name["admin_name"] . " Status Change to " . $stat;
        //  $this->addMemberlog($action);
    }
    public function change_visibility_testimonial()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_TESTIMONIALS, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
        // $action = "Admin " . $name["admin_name"] . " Status Change to " . $stat;
        //  $this->addMemberlog($action);
    }
    public function change_visibility_client()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_CLIENT_REVIEWS, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }
    public function change_visibility_team()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_TEAM, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }
    public function editportfolioimages($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        //  $id = $this->request->getGet('id');
        //  $this->dataModule['portfolio'] = $model->get_all_rows(TBL_PORTFOLIO, "*", array('id' => $id));
        $this->dataModule['portfolio_images'] = $model->get_single_row(TBL_PORTFOLIO_IMAGES, "*", array('id' => $id));
        //return json_encode($this->dataModule['portfolio_images']);
        echo view('sitesetting/updateportfolioimage', $this->dataModule);
    }
    public function updateportfolioimages()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        // return json_encode($postData);
        $data = array(
            'file_title' => $postData['title'],
            'file_description' => $postData['description'],
            'type' => $postData['image_type'],
            'status' => 1,
            'updated' => $this->utc_time
        );
        if ($postData['file_type'] == 1) {
            $data['file_type'] = $postData['file_type'];
            if (isset($_FILES['image']) && !empty($_FILES['image'])) {
                $randdom = round(microtime(time() * 1000)) . rand(000, 999);
                $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
                $file_name1 = $randdom . '.' . $file_extension;

                if ($_FILES['image']["error"] <= 0) {
                    move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'portfolio/' . $file_name1);
                    $data['file_url'] = $file_name1;
                } else {
    // //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
                }
            }
        } else {
            $data['file_type'] = $postData['file_type'];
            $data['file_url'] = $postData['video_url'];
        }
        $result = $model->insert_data(TBL_PORTFOLIO_IMAGES, $data);
      //   $this->session->setFlashdataa('success_message', 'Portfolio Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/portfolio');
    }
    public function updateportfolio()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        // return json_encode($_FILES['images']);
        //  $id = $data['id'];$_POST
        // $data['title'] = $postData['title'];
        // $data['sub_title'] = $postData['sub_title'];
        // $data['updated'] = $this->utc_time;
        $data = array(
            'description' => $postData['description'],
            'status' => 1,
            'updated' => $this->utc_time
        );
        for ($i = 0; $i < count($_FILES['images']["name"]); $i++) {
            // $data['images'] = $_FILES['images']["name"][$i];


            if (isset($_FILES['images']["name"][$i]) && !empty($_FILES['images']["name"][$i])) {
                $randdom = round(microtime(time() * 1000)) . rand(000, 999);
                $file_extension = pathinfo($_FILES['images']["name"][$i], PATHINFO_EXTENSION);
                $file_name1 = $randdom . '.' . $file_extension;
                if ($_FILES['images']["error"][$i] <= 0) {
                    move_uploaded_file($_FILES['images']['tmp_name'][$i], IMAGE_UPLOAD_PATH  . 'portfolio/apptab/' . $file_name1);
                    $data['images'] = $file_name1;
                } else {
    // //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
                }
            }
        }
        // return json_encode($data);
        $result = $model->update_data(TBL_PORTFOLIO, $data, array('id' => 1));
        //return json_encode($result);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/portfolio');
    }
    public function updatequestion($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        //  $id = $data['id'];$_POST
        // $data['title'] = $postData['title'];
        // $data['sub_title'] = $postData['sub_title'];
        // $data['updated'] = $this->utc_time;
        $data = array(

            'question' =>  $postData['question'],
            'answer' => $postData['answer'],

            'updated' => $this->utc_time

        );


        // return json_encode($data);
        $result = $model->update_data(TBL_FREQUENTLY_ASKED_QUESTION, $data, array('id' => $id));
        //return json_encode($result);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/faq');
    }
    public function updatecalltoaction()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        // return json_encode($postData);
        $data = array(
            'title' => $postData['title'],
            'description' =>  $postData['description'],
            'url' => $postData['url'],
            'updated' => $this->utc_time,
        );
        //    return json_encode($_FILES['image']);
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'calltoaction/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        // return json_encode($data);
        $result = $model->update_data(TBL_CALL_TO_ACTION, $data, array('id' => 1));
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/calltoaction');
    }
    public function updatetopservices()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        if (array_key_exists('first_tab_status', $postData)) {
            $first_tab_status = 1;
        } else {
            $first_tab_status = 0;
        }

        if (array_key_exists('second_tab_status', $postData)) {
            $second_tab_status = 1;
        } else {
            $second_tab_status = 0;
        }

        if (array_key_exists('third_tab', $postData)) {
            $third_tab = 1;
        } else {
            $third_tab = 0;
        }

        // return json_encode($postData);
        $data = array(
            'service1_name' =>  $postData['service1_name'],
            'service2_name' => $postData['service2_name'],
            'service3_name' =>  $postData['service3_name'],
            'service1_status' => $first_tab_status,
            'service2_status' => $second_tab_status,
            'service3_status' => $third_tab,
            'service1_subtitle' =>  $postData['service1_sub_title'],
            'service2_subtitle' => $postData['service2_sub_title'],
            'service3_subtitle' =>  $postData['service3_sub_title'],
            'service1_description' => $postData['service1_description'],
            'service2_description' => $postData['service2_description'],
            'service3_description' => $postData['service3_description'],
            //   'service_img' =>  $postData['service1_name'],

            'updated' => $this->utc_time
        );

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'topservices/' . $file_name1);
                $data['service_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->update_data(TBL_TOP_SERVICES, $data, array('id' => 1));
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/topservices');
    }


    public function contactus()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['contact'] = $model->get_all_rows(TBL_CONTACT_US, "*");
        echo view('sitesetting/contactus', $this->dataModule);
    }

    public function updatefeaturesservices($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        
        $data = array(
            'description' => $postData['description'],
            'title' => $postData['title'],
            'subtitle' => $postData['subtitle'],
            'image' => '',
            'updated' => $this->utc_time
        );
        
        $this->dataModule['service'] =  $model->get_single_row(TBL_FEATURED_SERVICES,"*",$where = array('id' => $id));
        $preimage= $this->dataModule['service'] ;
        $old_image =$preimage['image'];

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'services/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
                $data['image'] = $old_image;
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        
        $result = $model->update_data(TBL_FEATURED_SERVICES, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'Featured Services Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/featuressetting');
    }

    public function change_visibility()
    {
        $model = new Sitefunction();
        $model->protect(false);
        //  return json_encode("hello");
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);

        $model->update_data(TBL_CONTACT_US, $data_array,  array('id' => $this->request->getPost('id')));

        if (trim($this->request->getPost('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }




    public function change_visibility_featuredservices()
    {
        $model = new Sitefunction();
        $model->protect(false);
        //  return json_encode("hello");
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);

        $model->update_data(TBL_FEATURED_SERVICES, $data_array,  array('id' => $this->request->getPost('id')));
        if (trim($this->request->getPost('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }

    public function change_visibility_asked_question()
    {
        $model = new Sitefunction();
        $model->protect(false);
        //  return json_encode("hello");
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_FREQUENTLY_ASKED_QUESTION, $data_array,  array('id' => $this->request->getPost('id')));
        if (trim($this->request->getPost('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }

    public function features()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['features'] = $model->get_all_rows(TBL_FEATURES, "*");
        echo view('sitesetting/featuresindex', $this->dataModule);
    }

    public function editfeatures()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        // return json_encode($postData);
        $data = array(
            'tab1_description' =>  $postData['tab1_description'],
            'tab4_description' => $postData['tab4_description'],
            'tab1_title' =>  $postData['tab1_title'],
            'tab1_subtitle' => $postData['tab1_subtitle'],
            'tab3_subtitle' =>  $postData['tab3_subtitle'],
            'tab4_subtitle' => $postData['tab4_subtitle'],
            'tab2_description' => $postData['tab2_description'],
            'tab2_title' => $postData['tab2_title'],
            'tab2_subtitle' => $postData['tab2_subtitle'],
            'tab4_title' => $postData['tab4_title'],
            'tab3_title' => $postData['tab3_title'],
            'tab5_description' => $postData['tab5_description'],
            'tab3_description' => $postData['tab3_description'],
            'tab5_title' => $postData['tab5_title'],
            'tab6_description' => $postData['tab6_description'],
            'tab6_title' => $postData['tab6_title'],
            'tab6_subtitle' => $postData['tab6_subtitle'],
            'tab5_subtitle' => $postData['tab5_subtitle'],
            'updated' => $this->utc_time
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'features/' . $file_name1);
                $data['tab1_image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['tab2_image']) && !empty($_FILES['tab2_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['tab2_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['tab2_image']["error"] <= 0) {
                move_uploaded_file($_FILES['tab2_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'features/' . $file_name1);
                $data['tab2_image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['tab3_image']) && !empty($_FILES['tab3_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['tab3_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['tab3_image']["error"] <= 0) {
                move_uploaded_file($_FILES['tab3_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'features/' . $file_name1);
                $data['tab3_image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }

        if (isset($_FILES['tab4_image']) && !empty($_FILES['tab4_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['tab4_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['tab4_image']["error"] <= 0) {
                move_uploaded_file($_FILES['tab4_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'features/' . $file_name1);
                $data['tab4_image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }

        if (isset($_FILES['tab5_image']) && !empty($_FILES['tab5_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['tab5_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['tab5_image']["error"] <= 0) {
                move_uploaded_file($_FILES['tab5_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'features/' . $file_name1);
                $data['tab5_image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['tab6_image']) && !empty($_FILES['tab6_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['tab6_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['tab6_image']["error"] <= 0) {
                move_uploaded_file($_FILES['tab6_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'features/' . $file_name1);
                $data['tab6_image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        //return json_encode($data);
        $result = $model->update_data(TBL_FEATURES, $data, array('id' => 1));
        //return json_encode($result);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/features');
    }
    public function addfaqquestion()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addfaq', $this->dataModule);
    }
    public function addfaq()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();

        //print_r($postData);
        //return ;
        $data = array(
            'title' => $postData['title'],
            'subtitle' => $postData['subtitle'],
            'image' => '',
            'description' => $postData['description'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time,
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->insert_data(TBL_FAQ, $data);
      //   $this->session->setFlashdataa('success_message', 'FAQ Added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/frequentlyaskedquestion');
    }
    public function editfaq($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['faq'] = $model->get_single_row(TBL_FAQ, '*', array('id' => $id));
        echo view('sitesetting/faq', $this->dataModule);
    }
    public function updatefaqquestion($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' => $postData['title'],
            'subtitle' => $postData['subtitle'],
            'image' => '',
            'description' => $postData['description'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time,
        );
        
        $this->dataModule['project'] =  $model->get_single_row(TBL_FAQ,"*",$where = array('id' => $id));
        $preimage= $this->dataModule['project'] ;

       // return json_encode($preimage);
        $old_image =$preimage['image'];

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
                $data['image'] = $old_image;
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->update_data(TBL_FAQ, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'FAQ Added Successfully');

        return redirect()->to(COMMON_DESIGN_PATH . '/frequentlyaskedquestion');
    }
    public function deletefaq($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $result = $model->delete_data(TBL_FAQ, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'FAQ Deleted Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/faq');
    }

    public function frequentlyaskedquestion()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['faq'] = $model->get_all_rows(TBL_FAQ, "*");
        echo view('sitesetting/faqindex', $this->dataModule);
    }
    
    public function addfeaturedprojecttagline()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['tagp'] = $model->get_all_rows(TBL_TEMPLATE, "*" ,array('id' => 4));
        echo view('sitesetting/addfeaturedprojecttagline', $this->dataModule);
    }
    
    public function  updateprojecttagline($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
    
       $data = array(
            'title' =>  $postData['title'],
            'subtitle' =>  $postData['subtitle'],
            'status' => 1,
            'updated_at' => $this->utc_time
       );
       $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
     //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/frequentlyaskedquestion');
      }


      
      public function  updatenewstagline1($id)
      {
         $model = new Sitefunction();
         $model->protect(false);
         $postData = $this->request->getPost();
      
         $data = array(
              'title' =>  $postData['title'],
              'subtitle' =>  $postData['subtitle'],
              'status' => 1,
              'updated_at' => $this->utc_time
         );
         $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
      
       //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
         return redirect()->to(COMMON_DESIGN_PATH . '/insightandtrends');
        }




    public function updatetestimonials($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'name' =>  $postData['name'],
            'position' => $postData['position'],
            'description' =>  $postData['description'],
            'updated' => $this->utc_time
        );

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'testimonials/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }


        //   return json_encode($data);
        $result = $model->update_data(TBL_TESTIMONIALS, $data, array('id' => $id));
        //return json_encode($result);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/testimonials');
    }

    public function testimonials()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['testimonials'] = $model->get_all_rows(TBL_TESTIMONIALS, "*");
        echo view('sitesetting/testimonialindex', $this->dataModule);
    }

    public function edittestimonials($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['testimonials'] = $model->get_all_rows(TBL_TESTIMONIALS, "*", array('id' => $id));
        echo view('sitesetting/testimonials', $this->dataModule);
    }
    public function addtestimonials()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'name' => $postData['name'],
            'position' => $postData['position'],
            'description' => $postData['description'],
            'status' => 1,
            'created' => $this->utc_time
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'testimonials/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->insert_data(TBL_TESTIMONIALS, $data);
      //   $this->session->setFlashdataa('success_message', 'Testimonial Added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/testimonials');
    }

    public function  updatetestimonialtagline($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
    
       $data = array(
            'title' =>  $postData['title'],
            'status' => 1,
            'updated_at' => $this->utc_time
       );
       $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
    
     //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/testimonials');
      }

    public function addtestmonialtagline()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $this->dataModule['tagt'] = $model->get_all_rows(TBL_TEMPLATE, "*" ,array('id'=>3));
      echo view('sitesetting/updatetestmonialtagline', $this->dataModule);
  }


    public function companydetails()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['features'] = $model->get_all_rows(TBL_COMPANY, "*");
        echo view('sitesetting/companydetails', $this->dataModule);
    }

    public function category()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['category'] = $model->get_all_rows(TBL_CATEGORY, "*");
       // return json_encode($this->dataModule['category']);
        echo view('sitesetting/category', $this->dataModule);
    }

    
    public function editcompanydetails($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['company'] = $model->get_single_row(TBL_COMPANY, "*", array('id' => $id));
        echo view('sitesetting/updatecompanydetails', $this->dataModule);
    }

   public function  updatecomanydetails($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
       $start_time = $_POST["start_time"];
       $end_time = $_POST["end_time"];
       $officetime = $start_time . ' - ' . $end_time;
       $day1 = $_POST["day1"];
       $day2 = $_POST["day2"];
       $workingday = $day1 . ' - ' . $day2;

       if (array_key_exists('twitter_status', $postData)) {
        $twitter_status = 1;
        } else {
            $twitter_status = 0;
        }

        if (array_key_exists('facebook_status', $postData)) {
            $facebook_status = 1;
        } else {
            $facebook_status = 0;
        }

        if (array_key_exists('google_status', $postData)) {
            $google_status = 1;
        } else {
            $google_status = 0;
        }

        if (array_key_exists('linkedin_status', $postData)) {
            $linkedin_status = 1;
        } else {
            $linkedin_status = 0;
        }

       $data = array(
           'name' => $postData['name'],
           'tagline' => $postData['tagline'],
           'email' => $postData['email'],
           'contactno' => $postData['contactno'],
           'officetime' => $officetime,
           'workingday' => $workingday,
           'facebook' => $postData['facebook_link'],
           'facebook_status' => $facebook_status,
           'twitter' => $postData['twitter_link'],
           'twitter_status' => $twitter_status,
           'linkedin' => $postData['linkedin_link'],
           'linkedin_status' => $linkedin_status,
           'google' => $postData['google_link'],
           'address' =>$postData['address'],
           'google_status' => $google_status,
           'logo' => '',
           'status' => 1,
           'updated' => $this->utc_time
       );
         // return json_encode($data);
         $this->dataModule['company'] =  $model->get_single_row(TBL_COMPANY,"*");
         $preimage=  $this->dataModule['company'] ;

         $old_image =$preimage['logo'];

       if (isset($_FILES['logo']) && !empty($_FILES['logo'])) {
           $randdom = round(microtime(time() * 1000)) . rand(000, 999);
           $file_extension = pathinfo($_FILES['logo']["name"], PATHINFO_EXTENSION);
           $file_name1 = $randdom . '.' . $file_extension;
           if ($_FILES['logo']["error"] <= 0) {
               move_uploaded_file($_FILES['logo']['tmp_name'], IMAGE_UPLOAD_PATH  . 'company/' . $file_name1);
               $data['logo'] = $file_name1;
           } else {
            $data['logo'] = $old_image;

             //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
           }
       }

       $result = $model->update_data(TBL_COMPANY, $data, array('id' => $id));
     //   $this->session->setFlashdataa('success_message', 'company details Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/companydetails');
    }
    public function  updatecategory($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
     // return  json_encode($postData);
       $data = array(
        'name' =>  $postData['point'],
        'status' => 1,
        'updated' => $this->utc_time
       );
       //echo json_encode($data);
      // return ;

       $result = $model->update_data(TBL_CATEGORY, $data, array('id' => $id));
     //   $this->session->setFlashdataa('success_message', 'point Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/category');
    }

    public function editcategary($id)
     {
         $model = new Sitefunction();
         $model->protect(false);
         $this->dataModule['category'] =  $model->get_single_row(TBL_CATEGORY, "*", array('id' => $id));
         echo view('sitesetting/updatecategory', $this->dataModule);
     }


     
    public function gallary()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $join = array(
           TBL_CATEGORY . ' as c ' => 'c.id=b.category_id',
        );
        $this->dataModule['gallary'] =  $model->get_all_rows(TBL_GALLARY . ' as b ', "b.*,c.name as category_name",array(),$join);
    
        echo view('sitesetting/viewgallary', $this->dataModule);
    }

    public function status_data($id) {
        // return json_encode($id);
         $model = new Sitefunction();
         $this->dataModule['sub1'] = $model->get_all_rows(TBL_METHOD1, "*", array('image_id' => $id));
       //  return json_encode($this->dataModule['sub1']);
         return $this->response->setJSON($this->dataModule);
     }
     
     public function status_data2($id) {
               // return json_encode($id);
 
          $model = new Sitefunction();
          $this->dataModule['sub2'] = $model->get_all_rows(TBL_METHOD2, "*", array('image_id' => $id));
        //  return json_encode($this->dataModule['sub1']);
          return $this->response->setJSON($this->dataModule);
      }
      
    
    public function imageadd()
     {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
     // return json_encode($postData);
     // {"category":"1","name":"Sneha Yadav","description":"sss","subtitle":"ss","item1":"ss","subtitle1":"ss","item2":"ss","subtitle2":"ss","item3":"ss","subtitle3":"ss"}
        $data = array(
            'image' => '',
            'description'=>$postData['description'],
            'name' => $postData['name'],
            'category_id' => $postData['category'],
            'subtitle' => $postData['subtitle'],
            'item1' => $postData['item1'],
            'item2' => $postData['item2'],
            'item3' => $postData['item3'],
            'subitem1' => $postData['subtitle1'],
            'subitem2' => $postData['subtitle2'],
            'subitem3' => $postData['subtitle3'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );
       // return json_encode($data);
       if (isset($_FILES['image']) && !empty($_FILES['image'])) {
           
        $randdom = round(microtime(time() * 1000)) . rand(000, 999);
        $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
        $file_name1 = $randdom . '.' . $file_extension;
        if ($_FILES['image']["error"] <= 0) {
            move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'gallary/' . $file_name1);
            $data['image'] = $file_name1;
        } else {
          //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
        }
       
    }
    $result = $model->insert_data(TBL_GALLARY, $data);
    // //return json_encode($result);
    // $lastInsertID = $model->insertID(); //last id of brand
    // //return json_encode($lastInsertID);
    //   foreach ($subject1 as $subject) {
    //      $dataTbl1Subject1 = array(
    //          'image_id' => $lastInsertID,
    //          'points' => $subject,
    //          'created' => $this->utc_time,
    //          'updated' => $this->utc_time
    //      );

    //      $model = new Sitefunction();
    //      $model->protect(false);
    //      $model->insert_data(TBL_METHOD1, $dataTbl1Subject1);
    //  }

    //  foreach ($subject2 as $sub) {
    //      $dataTbl1Subject1 = array(
    //          'image_id' => $lastInsertID,
    //          'points' => $sub,
    //          'created' => $this->utc_time,
    //          'updated' => $this->utc_time
    //      );

    //      $model = new Sitefunction();
    //      $model->protect(false);
    //      $model->insert_data(TBL_METHOD2, $dataTbl1Subject1);
    //      $errorTbl1Subject1 = $model->error();
    //      // if (!empty($errorTbl1Subject1)) {
    //      //     return  var_dump($errorTbl1Subject1);
    //      // }
    //  }
      
  //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
    return redirect()->to(COMMON_DESIGN_PATH . '/gallary');     
    }
    
    public function addimage()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['category'] =  $model->get_all_rows(TBL_CATEGORY, "*", array('status' => 1));
        echo view('sitesetting/addimage', $this->dataModule);
    }



    public function pointsadd2()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
       // return json_encode($postData);
        $data = array(
            'name' =>  $postData['categary'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );
        $result = $model->insert_data(TBL_CATEGORY, $data);
      //   $this->session->setFlashdataa('success_message', 'points added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/category');
    }
    
    public function change_visibility_company()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
      $model->update_data(TBL_COMPANY, $data_array,  array('id' => $this->request->getPost('id')));
      //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
      $stat = "";
      if (trim($this->request->get_post('visibility')) == 1) {
          $stat = "Available";
      } else {
          $stat = "Unavailable";
      }
  }

    public function updatefaq()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();

        $data = array(
            'first_question' => $postData['question1'],
            'first_question_answer' => $postData['first_question_answer'],
            'second_question' => $postData['question2'],
            'second_question_answer' => $postData['second_question_answer'],
            'third_question' => $postData['question3'],
            'third_question_answer' => $postData['third_question_answer'],
            'fourth_question' => $postData['question4'],
            'fourth_question_answer' => $postData['fourth_question_answer'],
            'fifth_question' => $postData['question5'],
            'fifth_question_answer' => $postData['fifth_question_answer'],
            'sixth_question' => $postData['question6'],
            'sixth_question_answer' => $postData['sixth_question_answer'],
            'seventh_question' => $postData['question7'],
            'seventh_question_answer' => $postData['seventh_question_answer'],
            'eighth_question' => $postData['question8'],
            'eighth_question_answer' => $postData['eighth_question_answer'],
            'nineth_question' => $postData['question9'],
            'nineth_question_answer' => $postData['nineth_question_answer'],
            'updated' => $this->utc_time
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['first_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['second_image']) && !empty($_FILES['second_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['second_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['second_image']["error"] <= 0) {
                move_uploaded_file($_FILES['second_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['second_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['third_image']) && !empty($_FILES['third_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['third_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['third_image']["error"] <= 0) {
                move_uploaded_file($_FILES['third_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['third_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['fourth_image']) && !empty($_FILES['fourth_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['fourth_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['fourth_image']["error"] <= 0) {
                move_uploaded_file($_FILES['fourth_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['fourth_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['fifth_image']) && !empty($_FILES['fifth_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['fifth_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['fifth_image']["error"] <= 0) {
                move_uploaded_file($_FILES['fifth_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['fifth_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        //   return json_encode($_FILES['sixth_image']);
        if (isset($_FILES['sixth_image']) && !empty($_FILES['sixth_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['sixth_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['sixth_image']["error"] <= 0) {
                move_uploaded_file($_FILES['sixth_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['sixth_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['seventh_image']) && !empty($_FILES['seventh_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['seventh_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['seventh_image']["error"] <= 0) {
                move_uploaded_file($_FILES['seventh_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['seventh_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['eighth_image']) && !empty($_FILES['eighth_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['eighth_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['eighth_image']["error"] <= 0) {
                move_uploaded_file($_FILES['eighth_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['eighth_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['nineth_image']) && !empty($_FILES['nineth_image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['nineth_image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['nineth_image']["error"] <= 0) {
                move_uploaded_file($_FILES['nineth_image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'faq/' . $file_name1);
                $data['nineth_question_img'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }

        $result = $model->update_data(TBL_FAQ, $data, array('id' => 1));
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/frequentlyaskedquestion');
    }
    public function clientreviews()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['client'] = $model->get_all_rows(TBL_CLIENT_REVIEWS, "*");
        echo view('sitesetting/clientreviewsindex', $this->dataModule);
    }
    public function editclientreviews($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['clientreviews'] = $model->get_all_rows(TBL_CLIENT_REVIEWS, "*");
        echo view('sitesetting/clientreviews', $this->dataModule);
    }
    public function addclient()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addclient', $this->dataModule);
    }


    public function addbrandassociation()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        //return json_encode($postData);
        $data = array(
            'image' => '',
            'name' => $postData['name'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {

            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'brandassociation/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->insert_data(TBL_BRAND_ASSOCIATION, $data);
        //return json_encode($result);

      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/viewbrandassociation');
    }


    public function addclientreviews()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data = array();
        $data['name'] = $this->request->getPost('name');
        $data['title'] = $this->request->getPost('title');
        $data['description'] = $this->request->getPost('description');
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'clientreviews/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $data['status'] = 1;
        $data['created'] = date('Y-m-d H:i:s');
        $data['updated'] = date('Y-m-d H:i:s');
        $result = $model->insert_data(TBL_CLIENT_REVIEWS, $data);
      //   $this->session->setFlashdataa('success_message', 'Client Review Added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/clientreviews');
    }
    public function updateclientreviews($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'name' => $postData['name'],
            'title' => $postData['title'],
            'description' => $postData['description'],

            'updated' => $this->utc_time

        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'clientreviews/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }

        //   return json_encode($data);
        $result = $model->update_data(TBL_CLIENT_REVIEWS, $data, array('id' => $id));
        //return json_encode($result);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/clientreviews');
    }

    public function addtestmonial()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addtestmonial', $this->dataModule);
    }
    public function updateaboutus($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' => $postData['title'],
            'about_us_description' =>  $postData['aboutus'],
            'updated' => $this->utc_time
        );
        $result = $model->update_data(TBL_ABOUT_US, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/aboutus');
    }

    public function addteammember()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        if (array_key_exists('twitter_status', $postData)) {
            $twitter_status = 1;
        } else {
            $twitter_status = 0;
        }

        if (array_key_exists('facebook_status', $postData)) {
            $facebook_status = 1;
        } else {
            $facebook_status = 0;
        }

        if (array_key_exists('instagram_status', $postData)) {
            $instagram_status = 1;
        } else {
            $instagram_status = 0;
        }

        if (array_key_exists('linkedin_status', $postData)) {
            $linkedin_status = 1;
        } else {
            $linkedin_status = 0;
        }
        $data = array(
            'name' => $postData['name'],
            'position' => $postData['position'],
            'twitter_link' => $postData['twitter_link'],
            'facebook_link' => $postData['facebook_link'],
            'linkedin_link' => $postData['linkedin_link'],
            'instagram_link' => $postData['instagram_link'],
            'twitter_status' => $twitter_status,
            'facebook_status' => $facebook_status,
            'linkedin_status' => $linkedin_status,
            'instagram_status' => $instagram_status,
            'status' => 1,
            'created' => date('Y-m-d H:i:s'),
            'updated' => date('Y-m-d H:i:s')
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'team/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->insert_data(TBL_TEAM, $data);
      //   $this->session->setFlashdataa('success_message', 'Team Member Added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/team');
    }

    public function editteam($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['team'] = $model->get_all_rows(TBL_TEAM, '*', array('id' => $id));
        echo view('sitesetting/team', $this->dataModule);
    }
    public function addteam()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addteam', $this->dataModule);
    }
    public function team()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['team'] = $model->get_all_rows(TBL_TEAM, "*");
        echo view('sitesetting/teamindex', $this->dataModule);
    }

    public function fact()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['fact'] = $model->get_all_rows(TBL_FACT, "*");
        echo view('sitesetting/viewfact', $this->dataModule);
    }


  public function addfact()
  {
    $model = new Sitefunction();
    $model->protect(false);
    echo view('sitesetting/addfact', $this->dataModule);
  }


  public function factadd()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $postData = $this->request->getPost();
      $data = array(
          'title' =>  $postData['title'],
          'count' => $postData['count'],
          'icon' => $postData['icon'],
          'created' => $this->utc_time,
          'updated' => $this->utc_time
      );
    //   print_r($data);
    //   return ;
      $result = $model->insert_data(TBL_FACT, $data);
      return redirect()->to(COMMON_DESIGN_PATH . '/fact');
  }
  
  public function editfact($id)
  {
      $model = new Sitefunction();
      $model->protect(false);
      $this->dataModule['fact'] =  $model->get_single_row(TBL_FACT, "*", array('id' => $id));
      echo view('sitesetting/updatefact', $this->dataModule);
  }
  
  
  public function  updatefact($id)
  {
     $model = new Sitefunction();
     $model->protect(false);
     $postData = $this->request->getPost();
     $data = array(
          'title' =>  $postData['title'],
          'count' => $postData['count'],
          'icon' => $postData['icon'],
        //   'color' => $postData['iconcolor'],
         'updated' => $this->utc_time
     );
     $result = $model->update_data(TBL_FACT, $data, array('id' => $id));
   //   $this->session->setFlashdataa('success_message', 'fact updated Added Successfully');
     return redirect()->to(COMMON_DESIGN_PATH . '/fact');
     }


  public function change_visibility_fact()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
      $model->update_data(TBL_FACT, $data_array,  array('id' => $this->request->getPost('id')));
      //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
      $stat = "";
      if (trim($this->request->get_post('visibility')) == 1) {
          $stat = "Available";
      } else {
          $stat = "Unavailable";
      }
  }


  public function template()
  {
      $model = new Sitefunction();
      $model->protect(false);
      $this->dataModule['fact'] = $model->get_all_rows(TBL_FACT, "*");
      echo view('sitesetting/viewfact', $this->dataModule);
  }


public function addtemplate()
{
  $model = new Sitefunction();
  $model->protect(false);
  echo view('sitesetting/addfact', $this->dataModule);
}


public function templateadd()
{
    $model = new Sitefunction();
    $model->protect(false);
    $postData = $this->request->getPost();
    $data = array(
        'title' =>  $postData['title'],
        'count' => $postData['count'],
        'icon' => $postData['icon'],
        'created' => $this->utc_time,
        'updated' => $this->utc_time
    );
  //   print_r($data);
  //   return ;
    $result = $model->insert_data(TBL_FACT, $data);
    return redirect()->to(COMMON_DESIGN_PATH . '/fact');
}

public function edittemplate($id)
{
    $model = new Sitefunction();
    $model->protect(false);
    $this->dataModule['fact'] =  $model->get_single_row(TBL_FACT, "*", array('id' => $id));
    echo view('sitesetting/updatefact', $this->dataModule);
}


public function  updatetemplate($id)
{
   $model = new Sitefunction();
   $model->protect(false);
   $postData = $this->request->getPost();
   $data = array(
        'title' =>  $postData['title'],
        'count' => $postData['count'],
        'icon' => $postData['icon'],
       'updated' => $this->utc_time
   );
   $result = $model->update_data(TBL_FACT, $data, array('id' => $id));
 //   $this->session->setFlashdataa('success_message', 'fact updated Added Successfully');
   return redirect()->to(COMMON_DESIGN_PATH . '/fact');
   }


public function change_visibility_template()
{
    $model = new Sitefunction();
    $model->protect(false);
    $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
    $model->update_data(TBL_TEMPLATE, $data_array,  array('id' => $this->request->getPost('id')));
    //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
    $stat = "";
    if (trim($this->request->get_post('visibility')) == 1) {
        $stat = "Available";
    } else {
        $stat = "Unavailable";
    }
}


public function usertitle()
{
    $model = new Sitefunction();
    $model->protect(false);
    $this->dataModule['tag7'] =  $model->get_single_row(TBL_TEMPLATE, "*", array('id' => 7));
    echo view('sitesetting/usertitle', $this->dataModule);
}



public function  user()
{
    $model = new Sitefunction();
    $model->protect(false);
    $this->dataModule['user'] = $model->get_all_rows(TBL_USER, "*");
    echo view('sitesetting/user', $this->dataModule);
}


public function contacttitel()
{
    $model = new Sitefunction();
    $model->protect(false);
    $this->dataModule['tag'] =  $model->get_single_row(TBL_TEMPLATE, "*", array('id' => 1));
    echo view('sitesetting/edittagline', $this->dataModule);
}
public function contactform()
{
    $model = new Sitefunction();
    $model->protect(false);
    $this->dataModule['tag'] = $model->get_single_row(TBL_TEMPLATE, "*", array('id' => 9));
    echo view('sitesetting/contactform', $this->dataModule);
}

public function pretemplate()
{
    $model = new Sitefunction();
    $model->protect(false);
    $this->dataModule['point'] = $model->get_all_rows(TBL_CHECKPOINTS, "*");
    echo view('sitesetting/pretemplate', $this->dataModule);
}


    public function updateteam($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        if (array_key_exists('twitter_status', $postData)) {
            $twitter_status = 1;
        } else {
            $twitter_status = 0;
        }

        if (array_key_exists('facebook_status', $postData)) {
            $facebook_status = 1;
        } else {
            $facebook_status = 0;
        }

        if (array_key_exists('instagram_status', $postData)) {
            $instagram_status = 1;
        } else {
            $instagram_status = 0;
        }

        if (array_key_exists('linkedin_status', $postData)) {
            $linkedin_status = 1;
        } else {
            $linkedin_status = 0;
        }
        $data = array(
            'name' => $postData['name'],
            'position' => $postData['position'],
            'twitter_link' => $postData['twitter_link'],
            'facebook_link' => $postData['facebook_link'],
            'linkedin_link' => $postData['linkedin_link'],
            'instagram_link' => $postData['instagram_link'],
            'twitter_status' => $twitter_status,
            'facebook_status' => $facebook_status,
            'linkedin_status' => $linkedin_status,
            'instagram_status' => $instagram_status,

            'updated' => date('Y-m-d H:i:s')
        );
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'team/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->update_data(TBL_TEAM, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'Team Member Added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/team');
    }

    public function addpoints()
    {
    $model = new Sitefunction();
    $model->protect(false);
    echo view('sitesetting/addpoints', $this->dataModule);
    }

    
    public function pointsadd()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'point' =>  $postData['point'],
            'status' => 1,
            'created_at' => $this->utc_time,
            'updated_at' => $this->utc_time
        );
       // print_r($data);
        //return   json_encode($data);

        $result = $model->insert_data(TBL_CHECKPOINTS, $data);
       // $this->session->setFlashdata('success_message', 'points added Successfully');
        // return redirect()->to(COMMON_DESIGN_PATH . '/pretemplate');

        $data= array(
            "message"=>"Success"
        );
        $this->dataModule = $this->success($data);
        return $this->respond($this->dataModule);

      // echo view('sitesetting/pretemplate',$this->dataModule);
    }

    public function editpoints($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
       $record =  $model->get_all_rows(TBL_CHECKPOINTS, "*", array('id' => $id));
       // echo json_encode($this->dataModule['points']);
       $this->dataModule['points'] = $record[0];
        echo view('sitesetting/editpoints', $this->dataModule);
    }
    
    public function  updatepoint($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
       $data = array(
        'point' =>  $postData['point'],
        'status' => 1,
        'updated_at' => $this->utc_time
       );
       //echo json_encode($data);
      // return ;

       $result = $model->update_data(TBL_CHECKPOINTS, $data, array('id' => $id));
     //   $this->session->setFlashdataa('success_message', 'point Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/pretemplate');
    }


    public function policy()
    {
    $model = new Sitefunction();
    $model->protect(false);
    $this->dataModule['policy'] =  $model->get_all_rows(TBL_POLICY, "*");
    echo view('sitesetting/policy', $this->dataModule);

    }
    public function editpolicy($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['policy'] =  $model->get_single_row(TBL_POLICY, "*", array('id' => $id));
        echo view('sitesetting/editpolicy', $this->dataModule);
    }
    
    public function  updatepolicy($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
       $data = array(
           'terms' => $postData['terms'],
           'policy' => $postData['policy'],
           'updated' => $this->utc_time
       );
       $result = $model->update_data(TBL_POLICY, $data, array('id' => $id));
     //   $this->session->setFlashdataa('success_message', 'terms and policies Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/policy');
    }







    public function edittagline($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
   
        $this->dataModule['tag'] =  $model->get_single_row(TBL_TEMPLATE, "*", array('id' => $id));

        echo view('sitesetting/edittagline', $this->dataModule);
    }

    public function  updateuserline($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
    
       $data = array(
            'title' =>  $postData['title'],
            'subtitle' =>  $postData['subtitle'],
            'status' => 1,
            'updated_at' => $this->utc_time
       );
       $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
    
     //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/user');
    }







     public function  updatetagline($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
    
       $data = array(
            'title' =>  $postData['title'],
            'subtitle' =>  $postData['subtitle'],
            'status' => 1,
            'updated_at' => $this->utc_time
       );
       $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
    
     //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/pretemplate');
    }


    public function  contactformupdate($id)
    {
       $model = new Sitefunction();
       $model->protect(false);
       $postData = $this->request->getPost();
    
       $data = array(
            'title' =>  $postData['title'],
            'subtitle' =>  $postData['subtitle'],
            'status' => 1,
            'updated_at' => $this->utc_time
       );
       $result = $model->update_data(TBL_TEMPLATE, $data, array('id' => $id));
    
     //   $this->session->setFlashdataa('success_message', 'template Updated Successfully');
       return redirect()->to(COMMON_DESIGN_PATH . '/pretemplate');
    }

    public function video_content()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['onfocus'] = $model->get_all_rows(TBL_VIDEO_CONTENT, "*");
        echo view('sitesetting/videocontent', $this->dataModule);
    }
    public function updatevideocontent()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'title' => $postData['title'],
            'sub_title' => $postData['sub_title'],
            'sub_point' => $postData['subpoint'],
            'url' => $postData['url'],
            'updated' => $this->utc_time
        );
        if (isset($_FILES['video']) && !empty($_FILES['video'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['video']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['video']["error"] <= 0) {
                move_uploaded_file($_FILES['video']['tmp_name'], IMAGE_UPLOAD_PATH  . 'videocontent/' . $file_name1);
                $data['video'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'videocontent/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
        $result = $model->update_data(TBL_VIDEO_CONTENT, $data, array('id' => 1));
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/video_content');
    }
    public function updatefeatures()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'first_feature_title' =>  $postData['feature1_title'],
            'second_feature_title' => $postData['feature2_title'],
            'third_feature_title' =>  $postData['feature3_title'],
            'fourth_feature_title' => $postData['feature4_title'],
            'fifth_feature_title' =>  $postData['feature5_title'],
            'sixth_feature_title' => $postData['feature6_title'],
            'first_feature_description' => $postData['feature1_description'],
            'second_feature_description' => $postData['feature2_description'],
            'third_feature_description' => $postData['feature3_description'],
            'fourth_feature_description' => $postData['feature4_description'],
            'fifth_feature_description' => $postData['feature5_description'],
            'sixth_feature_description' => $postData['feature6_description'],
            'updated' => $this->utc_time
        );
        //   return json_encode($data);
        $result = $model->update_data(TBL_FEATURED_SERVICES, $data, array('id' => 1));
        //return json_encode($result);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/featuressetting');
    }
    
    public function blogcategory()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['blogcategory'] = $model->get_all_rows(TBL_BLOG_CATEGORY, "*");
    
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['fitstblogcategory'] = $model->get_single_row(TBL_BLOGS, "category_id",array('id'=>1));
    
        echo view('sitesetting/blogcategory', $this->dataModule);
    }
    
    
    public function change_visibility_blog_category()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_BLOG_CATEGORY, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }

    public function addblogcategary()
    {
        $model = new Sitefunction();
        $model->protect(false);
        echo view('sitesetting/addblogcategory', $this->dataModule);
    }
    

    public function blogcategoryadd()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'name' =>  $postData['categary'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );


        $result = $model->insert_data(TBL_BLOG_CATEGORY, $data);
      //   $this->session->setFlashdataa('success_message', 'points added Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/blogcategory');
    }
    public function editblogcategary($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['blogcategory'] =  $model->get_single_row(TBL_BLOG_CATEGORY, "*", array('id' => $id));
        echo view('sitesetting/updateblogcategory', $this->dataModule);
    }

    public function  updateblogcategory($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
        $data = array(
            'name' =>  $postData['point'],
            'status' => 1,
            'updated' => $this->utc_time
        );
       
        $result = $model->update_data(TBL_BLOG_CATEGORY, $data, array('id' => $id));
      //   $this->session->setFlashdataa('success_message', 'point Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/blogcategory');
    }

    public function blogs()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $join = array(
            TBL_BLOG_CATEGORY . ' as b ' => 'b.id=blog.category_id',
        );
        $this->dataModule['blogs'] =  $model->get_all_rows(TBL_BLOGS . ' as blog', "blog.*,b.name as category_name", array(), $join);
        // return json_encode( $this->dataModule['blogs']);
        echo view('sitesetting/blogs', $this->dataModule);
    }
    
    public function change_visibility_blogs()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $data_array = array('status' => trim($this->request->getPost('visibility')), 'updated' => $this->utc_time);
        $model->update_data(TBL_BLOGS, $data_array,  array('id' => $this->request->getPost('id')));
        //$name = $this->Sitefunction->get_single_row(TBL_ADMIN, 'admin_name', array('id' => $this->request->getPost('id')));
        $stat = "";
        if (trim($this->request->get_post('visibility')) == 1) {
            $stat = "Available";
        } else {
            $stat = "Unavailable";
        }
    }


    public function addblogs()
    {

        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['blogcategory'] =  $model->get_all_rows(TBL_BLOG_CATEGORY, "*", array('status' => 1));
        echo view('sitesetting/addblogs', $this->dataModule);
    }


    public function addblogdata()
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();
       // return json_encode($postData);
        $data = array(
            'title' => $postData['title'],
            'date' => $postData['date'],
            'subtitle' => $postData['subtitle'],
            'image' => '',
            'description' => $postData['description'],
            'category_id' => $postData['category'],
            'empimage' => '',
            'empname' => $postData['empname'],
            'empposition' => $postData['position'],
            'tagline' => $postData['tag'],
            'status' => 1,
            'created' => $this->utc_time,
            'updated' => $this->utc_time
        );

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'blog/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }

        if (isset($_FILES['empimage']) && !empty($_FILES['empimage'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['empimage']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['empimage']["error"] <= 0) {
                move_uploaded_file($_FILES['empimage']['tmp_name'], IMAGE_UPLOAD_PATH  . 'blog/' . $file_name1);
                $data['empimage'] = $file_name1;
            } else {
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }
       // return json_encode($data);

        $result = $model->insert_data(TBL_BLOGS, $data);
        $error = $model->errors();
        // return json_encode($error);
      //   $this->session->setFlashdataa('success_message', 'Site Setting Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/blogs');
    }


    public function editblog($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['blogcategory'] =  $model->get_all_rows(TBL_BLOG_CATEGORY, "*", array('status' => 1));
        $model = new Sitefunction();
        $model->protect(false);
        $this->dataModule['blogs'] =  $model->get_single_row(TBL_BLOGS, "*", array('id' => $id));
        //return json_encode( $this->dataModule['blog']);
        echo view('sitesetting/editblog', $this->dataModule);
    }


    public function  updateblogs($id)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $postData = $this->request->getPost();

        //return json_encode($postData);
        $data = array(
            'title' => $postData['title'],
            'date' => $postData['date'],
            'subtitle' => $postData['subtitle'],
            'image' => '',
            'description' => $postData['description'],
            'category_id' => $postData['category'],
            'empimage' => '',
            'empname' => $postData['empname'],
            'empposition' => $postData['position'],
            'tagline' => $postData['tag'],
            'status' => 1,
            'updated' => $this->utc_time
        );


        $this->dataModule['faq'] =  $model->get_single_row(TBL_BLOGS, "*", $where = array('id' => $id));
        $preimage =  $this->dataModule['faq'];
        $old_image = $preimage['image'];

        if (isset($_FILES['image']) && !empty($_FILES['image'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['image']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['image']["error"] <= 0) {
                move_uploaded_file($_FILES['image']['tmp_name'], IMAGE_UPLOAD_PATH  . 'blog/' . $file_name1);
                $data['image'] = $file_name1;
            } else {
                $data['image'] = $old_image;
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }


        $this->dataModule['faq'] =  $model->get_single_row(TBL_BLOGS, "*", $where = array('id' => $id));
        $preimage =  $this->dataModule['faq'];
        $old_image = $preimage['empimage'];

        if (isset($_FILES['empimage']) && !empty($_FILES['empimage'])) {
            $randdom = round(microtime(time() * 1000)) . rand(000, 999);
            $file_extension = pathinfo($_FILES['empimage']["name"], PATHINFO_EXTENSION);
            $file_name1 = $randdom . '.' . $file_extension;
            if ($_FILES['empimage']["error"] <= 0) {
                move_uploaded_file($_FILES['empimage']['tmp_name'], IMAGE_UPLOAD_PATH  . 'blog/' . $file_name1);
                $data['empimage'] = $file_name1;
            } else {
                $data['empimage'] = $old_image;
// //   $this->session->setFlashdataa('error', 'Error! Try again!!!');
            }
        }

        $result = $model->update_data(TBL_BLOGS, $data, array('id' => $id));
        $error = $model->errors();
        //return json_encode($error);
      //   $this->session->setFlashdataa('success_message', 'brand Updated Successfully');
        return redirect()->to(COMMON_DESIGN_PATH . '/blogs');
    }

}
