<?php
class Room
{
	public $floorName;
	public $roomName;
	public $power;
	public $appliances;//will be Array of Appliance Objects as used in RoomMaster

	public function __construct($floorName,$roomName,$power,$appliances='0')
	{
		$this->floorName=$floorName;
		$this->roomName=$roomName;
		$this->power=$power;
		$this->appliances=$appliances;
	}

	public function getAllAppliancesInRoom($roomObj,$applianceArray)
	{
		$roomObj->appliances=$applianceArray;
	}
}
?>