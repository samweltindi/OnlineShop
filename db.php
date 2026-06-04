<?php 
//display error(disable on a production server)
error_reporting(E_ALL);
ini_set('display_errors',1);
//connection parameters
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'OnlineShopDB';
//create connection
$conn = new mysqli($host,$user,'',$database);
//checking connection
if($conn->connect_error){
    //log error for debugging
    error_log("DB connection failed: ". $conn->connect_error);
    //friendly message
    die("Database connection faile. please try again later");
}
//set charset handles special characters
$conn->set_charset("utf8mb4");
?>