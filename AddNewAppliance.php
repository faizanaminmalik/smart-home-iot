<?php
// index.php file  
include_once("controller/AddNewApplianceController.php");  
  
$dash = new AddNewApplianceController();  
$dash->invoke();
?>