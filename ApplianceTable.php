<?php
/** use this dummy file to create new pages. copy 4 files : 
1. /dummy.php 
2. view/dummy.php
3. controller/dummyController.php
4. model/dummyModel.php 
**/
include_once("controller/applianceTableController.php");  
  
$Controller = new ApplianceTableController();  
$Controller->invoke();
?>