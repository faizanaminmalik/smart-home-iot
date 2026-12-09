<?php
/**
This is the main controller file.
*/
include_once("model/floorsLayoutModel.php");
include_once("model/FloorMaster.php");  
include_once("model/RoomMaster.php"); 
class floorLayoutController 
{
	public $model;
	public $floors;
	public $rooms;
	function __construct()
	{
		 $this->model = new floorLayoutModel(); 
		 $this->floors = new FloorMaster();	
		 $this->rooms = new RoomMaster();

	}

	public function invoke()  
     {  
     	 /** $floors = $this->model->showFloors();  
     	  if($floors==-1)
     	  {
     	  	die ("error");
     	  }**/
            //$NumberOfApps[]=array();
           // $NumberOfApps;
     	  $floorsArray = $this->floors->getAllFloors();
            //$floorsArray = $this->floors->getFloorNamesAndStatus();

     	  foreach ($floorsArray as $floorName) 
          {
               $floorObjects[]=$this->floors->getInfoForFloorLayout($floorName);
              // $NumberOfApps[]=$this->floors->getNumberOfOnAppliances($floorName);
               //$FloorStatus[]=$this->floors->getFloorStatus($floorName);
               //$FloorPower[]=$this->floors->getFloorPower($floorName);
          	$$floorName =$this->rooms->getAllRooms($floorName);
               foreach ($$floorName as $RoomName) {
                    $roomApps["$RoomName"]=$this->rooms->getNumberOfAppliancesinRoom($floorName,$RoomName);
               }
          }

          foreach ($floorObjects as $object) {
               $floorsObjects[]=$object;
          }
          /*foreach ($NumberOfApps as $IntValue) {
               $NumberApps[]=$IntValue;
          }
          foreach ($FloorStatus as $Value) {
               $FloorsStatus[]=$Value;
          }
          foreach ($FloorPower as $Value) {
               $FloorsPower[]=$Value;
          }*/
          include 'view/floors-layout.php'; 
     }  
     
}
?>