<?php
if(!defined('base_url')){
    $envBaseUrl = getenv('APP_BASE_URL');
    if($envBaseUrl !== false && $envBaseUrl !== ''){
        define('base_url', rtrim($envBaseUrl, '/') . '/');
    }elseif(!empty($_SERVER['HTTP_HOST'])){
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
        $scheme = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        if(!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])){
            $host = preg_replace('/:\d+$/', '', $host);
        }
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $prefix = (strpos($scriptName, '/cars/') === 0) ? '/cars/adms/' : '/adms/';
        define('base_url', $scheme . '://' . $host . $prefix);
    }else{
        define('base_url','http://localhost/cars/adms/');
    }
}
if(!defined('base_app')) define('base_app', str_replace('\\','/',__DIR__).'/');
if(!defined('DB_SERVER')) define('DB_SERVER', getenv('MYSQLHOST') ?: 'localhost');
if(!defined('DB_PORT')) define('DB_PORT', (int)(getenv('MYSQLPORT') ?: 3306));
if(!defined('DB_USERNAME')) define('DB_USERNAME', getenv('MYSQLUSER') ?: 'root');
if(!defined('DB_PASSWORD')) define('DB_PASSWORD', getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '');
if(!defined('DB_NAME')) define('DB_NAME', getenv('ADMS_DB_NAME') ?: 'adms_db');
?>
