<?php
// index.php file  
include_once("controller/AddNewFloorController.php");  
  
$floorController = new AddNewFloorController();  
$floorController->invoke();
?>