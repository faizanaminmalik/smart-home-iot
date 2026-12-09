<?php
//POST Variable
include_once("model/appModel.php");  
class AppController 
{
	public $model;
	public $aid;
	
	function __construct($aid)// gets Appliance Id (Pin number) from turnOnOff.php.it will further pass it to AppModel
	{
		 $this->model = new AppModel();
		 $this->aid =$aid; 	
	}

	public function invoke()  
     {  
     	  $this->model->turnAppOnOff($this->aid); //passes Appliance ID (pin number) to AppModel's Function
     }  
}
?>