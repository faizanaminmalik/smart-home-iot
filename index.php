<?php
// index.php file  
include_once("controller/dashboard.php");  
  
$dash = new DashboardController();  
$dash->invoke();
?>