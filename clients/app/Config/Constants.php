<?php

/*
 | --------------------------------------------------------------------
 | App Namespace
 | --------------------------------------------------------------------
 |
 | This defines the default Namespace that is used throughout
 | CodeIgniter to refer to the Application directory. Change
 | this constant to change the namespace that all application
 | classes should use.
 |
 | NOTE: changing this will require manually modifying the
 | existing namespaces of App\* namespaced-classes.
 */
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');

/*
 | --------------------------------------------------------------------------
 | Composer Path
 | --------------------------------------------------------------------------
 |
 | The path that Composer's autoload file is expected to live. By default,
 | the vendor folder is in the Root directory, but you can customize that here.
 */
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
 |--------------------------------------------------------------------------
 | Timing Constants
 |--------------------------------------------------------------------------
 |
 | Provide simple ways to work with the myriad of PHP functions that
 | require information to be in seconds.
 */
defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2592000);
defined('YEAR')   || define('YEAR', 31536000);
defined('DECADE') || define('DECADE', 315360000);

/*
 | --------------------------------------------------------------------------
 | Exit Status Codes
 | --------------------------------------------------------------------------
 |
 | Used to indicate the conditions under which the script is exit()ing.
 | While there is no universal standard for error codes, there are some
 | broad conventions.  Three such conventions are mentioned below, for
 | those who wish to make use of them.  The CodeIgniter defaults were
 | chosen for the least overlap with these conventions, while still
 | leaving room for others to be defined in future versions and user
 | applications.
 |
 | The three main conventions used for determining exit status codes
 | are as follows:
 |
 |    Standard C/C++ Library (stdlibc):
 |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
 |       (This link also contains other GNU-specific conventions)
 |    BSD sysexits.h:
 |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
 |    Bash scripting:
 |       http://tldp.org/LDP/abs/html/exitcodes.html
 |
 */
defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      || define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      || define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code

/*
 * --------------------------------------------------------------------
 * Constants
 * --------------------------------------------------------------------
*/

define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_DATABASE', 'pisysqvw_pisyst');


//DOMAIN Paths
define('DOMAIN_URL', 'http://localhost/SidhatvaPractice/');
define('SITE_URL', DOMAIN_URL . "clients");

//BASE Paths
define('DOMAIN_BASE_URL', $_SERVER['DOCUMENT_ROOT'] . '/SidhatvaPractice/');
define('BASE_URL', DOMAIN_BASE_URL . "/clients/");

//Assets
define('ASSETSPATH', SITE_URL . '/public/assets/');

//Includes
define('INCLUDE_PATH', BASE_URL . 'public/include');

//Image Paths
define('IMAGE_UPLOAD_PATH', DOMAIN_BASE_URL . '/uploads/');
define('FETCH_IMAGE', DOMAIN_URL . 'uploads/');

//Video Paths
//define('VIDEO_UPLOAD_PATH', DOMAIN_BASE_URL . '/uploads/');
//define('FETCH_VIDEO', DOMAIN_URL . '/uploads/');

define("TBL_PREFIX", "tbl_");
define('COMMON_DESIGN_PATH', SITE_URL . 'Commondesign');

//table variables 

define("TBL_ACCESS_RIGHTS", TBL_PREFIX . "admin_access_rights");
define("TBL_ADMIN", TBL_PREFIX . "admin");
define("TBL_ADMIN_LOG", TBL_PREFIX . "admin_logs");
define("TBL_EMAIL_PROMOTION", TBL_PREFIX . "email_promotion");
define("TBL_EMAIL_PROMOTION_USER", TBL_PREFIX . "email_promotion_user");
define("TBL_ADVERTISEMENTS", TBL_PREFIX . "advertisements");
define("TBL_ADVERTISEMENT_LOCATIONS", TBL_PREFIX . "advertisement_locations");
define("TBL_ADVERTISEMENT_SCHEDULE", TBL_PREFIX . "advertisement_schedule");
define("TBL_FAQ", TBL_PREFIX . "faq");
define("TBL_CONTACT_US", TBL_PREFIX . "contact_us");
define("TBL_CAROUSEL_DESIGN", TBL_PREFIX . "carousel_design");
define("TBL_FEATURED_SERVICES", TBL_PREFIX . "featured_services");
define("TBL_ABOUT_US", TBL_PREFIX . "about_us");
define("TBL_TOP_SERVICES", TBL_PREFIX . "top_services");
define("TBL_CALL_TO_ACTION", TBL_PREFIX . "call_to_action");
define("TBL_FEATURES", TBL_PREFIX . "features");
define("TBL_TESTIMONIALS", TBL_PREFIX . "testimonials");
define("TBL_CLIENT_REVIEWS", TBL_PREFIX . "client_reviews");
define("TBL_VIDEO_CONTENT", TBL_PREFIX . "video_content");
define("TBL_TEAM", TBL_PREFIX . "team");
define("TBL_FREQUENTLY_ASKED_QUESTION", TBL_PREFIX . "frequently_asked_question");
define("TBL_FREQUENTLY_ASKED_QUESTION_TITLE", TBL_PREFIX . "frequently_asked_question_title");
define("TBL_PORTFOLIO", TBL_PREFIX . "portfolio");
define("TBL_PORTFOLIO_IMAGES", TBL_PREFIX . "portfolio_images");
define("TBL_TEAM_TITLE", TBL_PREFIX . "team_title");
define("TBL_POLICY",TBL_PREFIX."policy");
define("TBL_BRAND_ASSOCIATION",TBL_PREFIX."brand_association");
define("TBL_PROGRESS_FEATURE",TBL_PREFIX."progress_feature");
define("TBL_BRAND",TBL_PREFIX."brand");
define("TBL_FACT",TBL_PREFIX."fact");
define("TBL_NEWS",TBL_PREFIX."news");
define("TBL_ACHIVEMENTS",TBL_PREFIX."achivements");
define("TBL_WHYCHOOSEUS",TBL_PREFIX."whychooseus");
define("TBL_COMPANY",TBL_PREFIX."company");
define("TBL_CHECKPOINTS",TBL_PREFIX."checkpoints");
define("TBL_TEMPLATE",TBL_PREFIX."template");
define("TBL_USER",TBL_PREFIX."user");
define("TBL_CATEGORY", TBL_PREFIX . "category");
define("TBL_GALLARY", TBL_PREFIX . "gallary");
define("TBL_SUBJECT1",TBL_PREFIX."method1");
define("TBL_SUBJECT2",TBL_PREFIX."method2");
define("TBL_BLOG_CATEGORY",TBL_PREFIX."blogs_category");
define("TBL_BLOGS",TBL_PREFIX."blogs");

//Paths
define('ABOUT_PATH',SITE_URL.'/about');
define('INDEX_PATH', SITE_URL . '/'); 
define('INDEX_PATH2', SITE_URL . '/index'); 
define('TERMS_PATH', SITE_URL . '/termsandpolicy'); 
define('GALLARY_PATH', SITE_URL . '/gallary'); 
define('BLOGS_PATH', SITE_URL . '/blogs'); 
define('PRODUCT_DETAILS', SITE_URL . '/productdetails'); 





//define('ABOUT_PATH', SITE_URL . 'about.php');

//define('USER_PATH', SITE_URL . 'user/');
//define('MASTER_PATH', SITE_URL . 'master');
//define("TBL_MEMBERS_TYPE", TBL_PREFIX .  "members_type");
//define("TBL_TASKS", TBL_PREFIX .  "tasks");
