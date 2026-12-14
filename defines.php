<?php
declare(strict_types=1);
$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) require $localConfig;
define('SITE_NAME','CinéGo');
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL',($https?'https':'http').'://'.$host);
$basePath = str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$basePath = rtrim($basePath,'/');
define('BASE_URL',$basePath === '/' ? '' : $basePath);
define('SITE_PATH',BASE_URL);
define('DB_HOST',getenv('CINEGO_DB_HOST') ?: ($CINEGO_DB_HOST ?? '127.0.0.1'));
define('DB_NAME',getenv('CINEGO_DB_NAME') ?: ($CINEGO_DB_NAME ?? 'cinego'));
define('DB_USER',getenv('CINEGO_DB_USER') ?: ($CINEGO_DB_USER ?? 'root'));
define('DB_PASS',getenv('CINEGO_DB_PASS') ?: ($CINEGO_DB_PASS ?? ''));
define('HEIWA_SITE_ID', getenv('CINEGO_HEIWA_SITE_ID') ?: ($CINEGO_HEIWA_SITE_ID ?? ''));
define('HEIWA_API_KEY', getenv('CINEGO_HEIWA_API_KEY') ?: ($CINEGO_HEIWA_API_KEY ?? ''));
define('PATH_CONTROLLERS',__DIR__.'/controllers');
define('PATH_ADMINCONTROLLERS',__DIR__.'/controllers/admin');
define('PATH_VIEWS',__DIR__.'/views');
define('PATH_MODELS',__DIR__.'/models');
define('PANEL_ADMIN','/Admin');
if(session_status()!==PHP_SESSION_ACTIVE){
  ini_set('session.use_only_cookies','1'); ini_set('session.use_strict_mode','1');
  session_set_cookie_params(['lifetime'=>0,'path'=>BASE_URL===''?'/':BASE_URL.'/','secure'=>$https,'httponly'=>true,'samesite'=>'Lax']);
  session_start();
}
