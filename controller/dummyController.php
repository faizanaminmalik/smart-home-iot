<?php
/**
This is the main controller file.
*/
include_once("model/dummyModel.php");  
class dummyController 
{
	public $model;
	
	function __construct()
	{
		 $this->model = new dummyModel(); 	
	}

	public function invoke()  
     {  
     	  $dummyText = $this->model->dummy();  
     	  //now the $apps will contain an array of all the appliances that were obtained from the database
     	  //it will be used by the view that will be present next
          include 'view/dummy.php'; 
     }  
}
?>