<?php 
$flrName= $_POST['fname'];//POST variable received from view AJAX call
include_once("controller/floorSwitchController.php"); 
$switcher = new FloorSwitchController($flrName);  //PAss Floorname to floorSwitchController Constructor
$switcher->invoke();
?>