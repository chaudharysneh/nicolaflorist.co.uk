<?php

// Set session parameters
ini_set('session.gc_maxlifetime', 3600);
session_set_cookie_params(3600);
session_start();
ob_start();

// Include necessary files
$path = "includes";
include_once $path . '/db.php';
include_once $path . '/custom-functions.php';
include_once $path . '/paginator.class.php';
include_once $path . '/define.php';
include_once $path . '/class-login.php';
include_once $path . '/jwt_helper.php';
include_once $path . '/class-reports.php';

// Instantiate the ConnectDb class
$obj_footer = new ConnectDb();

// Get the shop_id from the query string
$shop_id = $_GET['shop_id'];

// Fetch social media data based on shop_id
$record = $obj_footer->fetchSocialMedia($shop_id);

// Output the user content
echo $record->user_content;
