<?php

namespace App\Core;

use App\Core\BaseController;
use App\Models\Sitefunction;
use Twilio\Rest\Client;


class MyController extends BaseController
{

    public function __construct()
    {
        parent::__construct();
        $model = new Sitefunction();
    }
    function checkLogin()
    {
        if ($this->session->get('admin_id') == null) {
            return redirect()->to(LOGOUT_PATH);
        } else {
            return $this->session->get('admin_name');
        }
    }

    function addMemberlog($action)
    {
        $model = new Sitefunction();
        $model->protect(false);
        $log_data = array();
        $log_data['admin_id'] = $this->session->get('admin_id');
        $log_data['action'] = $action;
        $log_data['status'] = 1;
        $log_data['created'] = $this->utc_time;
        $log_data['updated'] = $this->utc_time;
        $model->insert_data(TBL_LOGS ,$log_data);
    }
     public function getDateFormat($date)
    {
        $date1 = new DateTime($date);
        $date2 = new DateTime("now");

        $interval = $date1->diff($date2);

        $finaldate = "";
        if ($interval->y != 0) {
            $finaldate = $interval->y . " years ago";
        } else if ($interval->m != 0) {
            $finaldate = $interval->m . " months ago";
        } else if ($interval->d != 0) {
            $finaldate = $interval->d . " days ago";
        } else if ($interval->h != 0) {
            $finaldate = $interval->h . " hours ago";
        } else if ($interval->i != 0) {
            $finaldate = $interval->i . " minutes ago";
        } else if ($interval->s != 0) {
            $finaldate = $interval->s . " seconds ago";
        }

        return $finaldate;
    }

    public function getKey()
    {
        return "my_application_secret";
    }


    function success($json)
    {
        $jsonData = array(
            "success" => true,
            "payload" => $json,
            "error" => array(
                "code" => 0,
                "message" => "",
            ),
        );

        return $jsonData;
    }

    function failure($error_code, $message = "")
    {
        $jsonData = array(
            "success" => false,
            "payload" => (object)array(),
            "error" => array(
                "code" => $error_code,
                "message" => $message == "" ? $this->statuscodes[$error_code] : $message,
            ),
        );

        return $jsonData;
    }

    function verify($request)
    {
        $key = $this->getKey();

        if ($request->header("Authorization") == null) {
            $userId = -1;
        } else {
            $authHeader = $request->header("Authorization");
            $authHeader = $authHeader->getValue();
            $token = $authHeader;
            $userId = -1;
            try {
                $decoded = JWT::decode($token, $key, array("HS256"));

                if ($decoded) {
                    $userId = $decoded->data;
                }
            } catch (Exception $e) {
                $userId = -1;
            }
        }

        return $userId;
    }

    public function sendMail($to, $subject, $body)
    {
        $email = \Config\Services::email();
        $email->setFrom('noreply@pisystindia.com', 'Siddhatva');
        $email->setTo($to);
        $email->setReplyTo('noreply@pisystindia.com');
        $email->setSubject($subject); 
        $email->setMessage($body); 
       // $email->setAltMessage($body);


        if ($email->send()) {
            return 1;
        } else {
            
            return 0;
        }
    }

    public function sendTestMail($to, $subject, $message)
    {
        $email = \Config\Services::email();
        $email->setTo($to);
        $email->setFrom('noreply@pisystindia.com','Siddhatva');

        $email->setSubject($subject);
        $email->setMessage($message);

        if ($email->send()) {
            return "IF : " . $email->printDebugger(['headers']);
        } else {
            return "Else : " . $email->printDebugger(['headers']);
        }
    }



    public function generateOTP()
    {

        $generator = "1357902468";
        $n = 4;
        $result = "";

        for ($i = 1; $i <= $n; $i++) {
            $result .= substr($generator, (rand() % (strlen($generator))), 1);
        }

        return $result;
    }



    public function generateOTPSixDigit()
    {

        $generator = "1357902468";
        $n = 6;
        $result = "";

        for ($i = 1; $i <= $n; $i++) {
            $result .= substr($generator, (rand() % (strlen($generator))), 1);
        }

        return $result;                

    }
public function sendmailtouser($email,$message,$body)
    {
           $email = \Config\Services::email();                                // Set email format to HTML
            $email->setSubject($message);
            $email->setMessage($body);
            return $email->send();
            
    } 
            
    
    



    
}