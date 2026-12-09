<?php 
$aid= $_POST['num'];//num is the Appliance ID (Pin Number) and is obtained from view's ajax URL query. It is passed along to scripts..
include_once("controller/appController.php"); 
$switcher = new AppController($aid);  //PAss Appliance ID (Pin Number) to AppController Constructor
$switcher->invoke();
?>