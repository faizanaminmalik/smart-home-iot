<?php
// index.php file  
include_once("controller/AddNewRoomController.php");  
  
$roomController = new AddNewRoomController();  
$roomController->invoke();
?>