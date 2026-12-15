<?php

define("DB_HOST", "localhost");
define("DB_USERNAME", "root");
define("DB_PASSWORD", "your_db_password");
define("DB_NAME", "E-commerce");

// Show dates and times in Armenian time (PHP defaults to UTC)
date_default_timezone_set("Asia/Yerevan");

// Stripe (test mode). Put your secret key from https://dashboard.stripe.com/test/apikeys here.
define("STRIPE_SECRET_KEY", "sk_test_your_key_here");
define("STRIPE_CURRENCY", "amd");

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = $protocol . "://" . $host . $scriptDir . "/index.php?page=";

function url($path)
{
    global $baseUrl;
    return $baseUrl . $path;
}



?>