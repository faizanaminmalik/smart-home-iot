<?php
/**
This is the main controller file that is invoked first the dashboard is displayed.
*/
include_once("model/dashboard.php");  
class DashboardController 
{
	public $model;
	
	function __construct()
	{
		 $this->model = new DashboardModel(); 	
	}

	public function invoke()  
     {  
     	  $apps = $this->model->getAllAppliances();  
          $pwr=$this->model->getTotalPower();
          $per=$this->model->getPowerPercent();
     	  //now the $apps will contain an array of all the appliances that were obtained from the database
     	  //it will be used by the view that will be present next
          include 'view/dashboard.php'; 
     }  
}
?>