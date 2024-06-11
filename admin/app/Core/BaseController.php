<?php

namespace App\Core;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */

class BaseController extends Controller
{
	/**
	 * An array of helpers to be loaded automatically upon
	 * class instantiation. These helpers will be available
	 * to all other controllers that extend BaseController.
	 *
	 * @var array
	 */
	protected $helpers = [];

	/**
	 * Constructor.
	 *
	 * @param RequestInterface  $request
	 * @param ResponseInterface $response
	 * @param LoggerInterface   $logger
	 */
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		// Do Not Edit This Line
		parent::initController($request, $response, $logger);
		
		//$config         = new \Config\Encryption();
		//$config->key    = 'TheBigSecretKeyOfHiddenDataIn2021ForXloGist';
		//$config->driver = 'OpenSSL';
		//$this->encrypter = \Config\Services::encrypter($config);
		//--------------------------------------------------------------------
		// Preload any models, libraries, etc, here.
		//--------------------------------------------------------------------
		// E.g.: $this->session = \Config\Services::session();

	}
	public function __construct()
	{
		date_default_timezone_set('Asia/Kolkata');
		$this->utc_time = date('Y-m-d H:i:s');
		$this->utc_date = date('Y-m-d');
		$config         = new \Config\Encryption();
		$config->key    = 'TheBigSecretKeyOfHiddenDataIn2021ForXloGist';
		$config->driver = 'OpenSSL';
		$this->encrypter = \Config\Services::encrypter($config);
		
        $this->session = \Config\Services::session();
		$this->session->start();
	}

	public function encrypt_password($message)
	{
		return password_hash($message, PASSWORD_BCRYPT, array('cost' => 12));
	}

	public function verify_password($input, $password)
	{
		return password_verify($input, $password);
	}
	public function image_upload($image, $path)
	{
		if (isset($image) && !empty($image)) {
			$randdom = round(microtime(time() * 1000)) . rand(000, 999);
			$file_extension1 = pathinfo($image["name"], PATHINFO_EXTENSION);
			$file_name1 = $randdom . '.' . $file_extension1;
			if ($image["error"] <= 0) {
				move_uploaded_file($image['tmp_name'], IMAGE_UPLOAD_PATH . $path . '/' . $file_name1);
				return $file_name1;
			} else {
				return -2;
			}
		} else {
			return -1;
		}
	}

	public function fetch_image($image, $path)
	{
		return DOMAIN_URL . $path . '/' . $image;
	}

	/*public function sendPushNotification($title, $description, $users)
    {
        $ids = array();
        foreach ($users as $id) {
            $data = $this->Common_model->get_single_row(TBL_USER_DEVICE_TOKEN, '*', array('user_id' => $id));
            if (!empty($data)) {
                array_push($ids, $data->device_token);
            }
        }

        $title = $title;
        $message = $description;


        $path_to_firebase_cm = 'https://fcm.googleapis.com/fcm/send';


        $fields = array(
            'registration_ids' => $ids,
            'priority' => 10,
            'notification' => array('title' => $title, 'body' =>  $message, 'sound' => 'default', 'badge' => "1", 'type_id' => "1"),
        );
        $headers = array(
            'Authorization:key=' . $this->settings->firebase_key,
            'Content-Type:application/json'
        );

        // Open connection  
        $ch = curl_init();
        // Set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $path_to_firebase_cm);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        // Execute post   
        $result = curl_exec($ch);
        // Close connection      
        curl_close($ch);
        return $result;
    }*/
}