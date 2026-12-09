<?php
include_once("model/floorSwitchModel.php");  
class FloorSwitchController 
{
	public $model;
	public $floorName;
	
	function __construct($fname)
	{
		 $this->model = new FloorSwitchModel();
		 $this->floorName =$fname; 	
	}

	public function invoke()  
     {  
     	  $this->model->turnFloorOnOff($this->floorName); //passes Appliance ID (pin number) to AppModel's Function
     }  
}
?>