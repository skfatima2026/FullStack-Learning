<?php

namespace App\Core;

use App\Core\BaseController;
use CodeIgniter\API\ResponseTrait;
use DateTime;
use Exception;

use Firebase\JWT\JWT;

class OldMyController extends BaseController
{
    use ResponseTrait;
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        $this->utc_time = date('Y-m-d H:i:s');
        $this->utc_date = date('Y-m-d');

        $this->statuscodes = array(
            404 => 'Invalid Api Call',
            300 => "Invalid Credentials",
            301 => "Account Deactivated",
            302 => "Authorization Failed",
            303 => "Data Missing",
            304 => "Already Available",
            305 => "User Not Registered",
            306 => "Invalid URL Format",

        );

        $this->dataModule = array();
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


    public function sendMail($to, $message, $body)
    {
        $email = \Config\Services::email();
        $email->setFrom('noreply@pisystindia.com','Siddhatva');
        $email->setTo($to);
        $email->setReplyTo('noreply@pisystindia.com');
        $email->setMessage($message);
        $email->setMessage($body);

        if ($email->send()) {
            return 1;
        } else {
            
            return 0;
        }
    }

    public function sendMail_old($to, $subject, $emailId,$phone,$message)
    {
        $email = \Config\Services::email();
        $email->setTo($to);
        $email->setFrom('engineering@siddhatva.co.in', 'Siddhatva');
        $email->setSubject($subject);
        $email->setMessage(
            "<!DOCTYPE html>
<html>

<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>

  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #F4F4F4;
      font-family: Arial, sans-serif;
      font-size: 16px;
      line-height: 1.5;
      color: #333333;
    }

    .container {
      width: 100%;
      max-width: 600px;
      margin: 0 auto;
      background-color: #FFFFFF;
      padding: 30px;
      box-sizing: border-box;
      box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.2);
      border-radius: 10px;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      font-weight: bold;
      color: #333333;
    }

    p {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      font-size: 16px;
      line-height: 1.5;
      color: #333333;
    }

    .table-wrapper {
      margin-top: 30px;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      border-spacing: 0;
      font-family: Arial, sans-serif;
      font-size: 16px;
      line-height: 1.5;
      color: #333333;
    }

    th,
    td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #DDDDDD;
    }

    th {
      background-color: #EEEEEE;
      font-weight: bold;
      color: #333333;
    }

    .footer {
      background-color: #F4F4F4;
      padding: 20px;
      box-sizing: border-box;
      text-align: center;
      border-radius: 0px 0px 10px 10px;
    }

    .footer p {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      font-size: 14px;
      line-height: 1.5;
      color: #666666;
    }

    .logo {
      display: block;
      margin: 0 auto;
      width: 200px;
      height: auto;
    }

    .project-name {
      font-size: 24px;
      font-weight: bold;
      text-align: center;
      margin-top: 20px;
      margin-bottom: 10px;
      color: #333333;
    }
  </style>
</head>

<body>
  <div class='container'>
    <img class='logo' src='https://daylaprecision-portal.in/public/assets/images/homeimages/DyalaPNG.png' alt='Logo'>
    <div class='project-name'>Contact Details</div>
    <table class='table-wrapper'>
      <tr>
        <th>Email:</th>
        <td>".$emailId."</td>
      </tr>
      <tr>
        <th>Phone:</th>
        <td>".$phone."</td>
      </tr>
      <tr>
        <th>Message:</th>
        <td>".$message."</td>
      </tr>
    </table>
  </div>
</body>

</html>
"
            
            );

        if ($email->send()) {
            return  $email->printDebugger(['headers']);
        } else {

            return $email->printDebugger(['headers']);
        }
    }

    public function sendTestMail($to, $subject, $message)
    {
        $email = \Config\Services::email();
        $email->setTo($to);
        $email->setFrom('mail_id', 'Project_name');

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
    
    public function masterSettings()
    {
        $model = new Sitefunction();
        $data = $model->get_single_row(TBL_MASTER_SETTINGS, "*", array('id' => 1));
        return $data['project_logo'];
    }

    public function masterSettingsname()
    {
        $model = new Sitefunction();
        $data = $model->get_single_row(TBL_MASTER_SETTINGS, "*", array('id' => 1));
        return $data['project_name'];
    }
    
    public function fetchImage()
    {
        $imagesArray = array();
        for ($i = 1; $i <= 8; $i++) {
            $assetspath = ASSETSPATH . 'images/ourteam/img-' . $i . '.jpg';
            array_push($imagesArray, $assetspath);
        }
        $index = array_rand($imagesArray);
        return $imagesArray[$index];
    }
}