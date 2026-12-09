<?php
/**
This is the main controller file.
*/
include_once("model/applianceTableModel.php");  
class ApplianceTableController 
{
	public $model;
	
	function __construct()
	{
		 $this->model = new ApplianceTableModel(); 	
	}

	public function invoke()  
     {  
     	  $applianceObjectsArray = $this->model->displayApplianceTable();  
     	  //now the $apps will contain an array of all the appliances that were obtained from the database
     	  //it will be used by the view that will be present next
          include 'view/applianceTable.php'; 
     }  
}
?>