<?php
ob_start();
ini_set('date.timezone','Asia/Karachi');
date_default_timezone_set('Asia/Karachi');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once('initialize.php');
require_once('classes/DBConnection.php');
require_once('classes/SystemSettings.php');

$db = new DBConnection;
$conn = $db->conn;

function redirect($url=''){
    if(!empty($url)){
        echo '<script>location.href="'.base_url .$url.'"</script>';
    }
}

function validate_image($file){
    global $_settings;
    if(!empty($file)){
        $ex = explode("?",$file);
        $clean_file = $ex[0];
        $ts = isset($ex[1]) ? "?".$ex[1] : '';
        if(is_file(base_app.$clean_file)){
            return base_url.$clean_file.$ts;
        }
    }
    $logo = $_settings->info('logo');
    if(!empty($logo)){
        $ex = explode("?",$logo);
        if(is_file(base_app.$ex[0])){
            return base_url.$logo;
        }
    }
    return base_url.'uploads/logo.png';
}

function format_num($number = '', $decimal = ''){
    if($number === null || $number === ''){
        return '0';
    }
    if(is_numeric($number)){
        $numStr = (string)$number;
        $ex = explode(".",$numStr);
        $decLen = isset($ex[1]) ? strlen(rtrim($ex[1],'0')) : 0;
        if(is_numeric($decimal)){
            return number_format((float)$number, (int)$decimal);
        }
        return number_format((float)$number, $decLen);
    }
    return "0";
}

function format_pkr($amount = 0, $compact = false){
    $val = is_numeric($amount) ? (float)$amount : 0.0;
    if($compact){
        if($val >= 10000000){
            return 'Rs. '.number_format($val / 10000000, 2).' Crore';
        }
        if($val >= 100000){
            return 'Rs. '.number_format($val / 100000, 2).' Lac';
        }
    }
    return 'PKR '.number_format($val, 0);
}

function isMobileDevice(){
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    $aMobileUA = array(
        '/iphone/i' => 'iPhone',
        '/ipod/i' => 'iPod',
        '/ipad/i' => 'iPad',
        '/android/i' => 'Android',
        '/blackberry/i' => 'BlackBerry',
        '/webos/i' => 'Mobile'
    );
    foreach($aMobileUA as $sMobileKey => $sMobileOS){
        if(preg_match($sMobileKey, $ua)){
            return true;
        }
    }
    return false;
}
ob_end_flush();
?>
