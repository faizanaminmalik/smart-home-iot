<?php
/**
This is the main controller file.
*/
//include_once("model/RoomLayoutModel.php"); 
include_once("model/FloorMaster.php");
include_once("model/RoomMaster.php"); 
class RoomLayoutController 
{
	
	public $rooms;
	public $floors;
	function __construct()
	{
		// $this->model = new RoomLayoutModel(); 
		$this->floors = new FloorMaster();	
		$this->rooms = new RoomMaster();

	}

	public function invoke()  
     {  
     	$floorsArray = $this->floors->getAllFloors();//returns Array of Floor Names from Model
     	foreach ($floorsArray as $floorName) 
          {
     		//$RoomsArray = $this->rooms->getAllRooms('zamato');
     		$$floorName =$this->rooms->getAllRooms($floorName); //Array with name 
     		foreach ($$floorName as $RoomName) {
     		//$rnme='$$floorName';
                    $roomDetails[]=$this->rooms->getRoomNameAndPower($floorName,$RoomName);
               //returns Room Name, Floor Name of Room, TOtal Power
               //$fnameArray[]=$RoomName;
               }
        	
          }
          //$roomDetails=(hello);
          include 'view/rooms-layout.php'; 	
     }  
     
}
?>