<?php 
require_once(__DIR__ . '/../functions/env_functions.php');
loadEnv(__DIR__ . '/../.env');

$apiKey = env('API_KEY');
define('BASE_URL', rtrim((isset($_SERVER['HTTPS']) ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'], '/'));

$captchaKeyServer = env('CAPTCHA_KEY_SERVER');
$captchaKeyClient = env('CAPTCHA_KEY_CLIENT');
?>