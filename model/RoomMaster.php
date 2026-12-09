<?php
include("config.php");
include("model/Room.php");
include("model/appliance.php");
class RoomMaster
{
	public function getAllRooms($fname)  
    {  
      $test='zamato';
         //connect to database
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          //run the store procedure
         $result = mysqli_query($connection,"CALL sp_getRooms('$fname')") or die("Query fail: " . mysqli_error());
            
          //Construct an array of objects
          while ($row = mysqli_fetch_row($result))
          {   
             $tmpArray1[] = $row[0];
          }
          return $tmpArray1;
          mysqli_close($connection);
    }  

    public function getNumberOfAppliancesinRoom($fname,$rname)
    {
      $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          //run the store procedure
         $result = mysqli_query($connection,"SELECT sf_totalAppliancesInRoom('$fname','$rname')") or die("Query fail number apps in room: " . mysqli_error());
            
          
          while ($row = mysqli_fetch_row($result))
          {   
             $res=$row[0];
          }
          $res2='$res';
          return $res;
          mysqli_close($connection);
    }

    public static function getAppliancesOfRoom($fname1,$rname1)
    {
      //$fname1='ground floor';
      //$rname1='kitchen';
      $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          //run the store procedure
          $result = mysqli_query($connection,"CALL sp_roomLayout('$fname1','$rname1')") or die("Query fail room apps: " . mysqli_error());
          while($row = mysqli_fetch_row($result))
          {
            $apps[]=new Appliance($row[0],$row[1],$row[2],$row[3]);//appliance id, appliance name, status, masterSwitch
            //$name=$row[1];
            //$apps["$name"]=$row[2];
          }
          return $apps;
          //mysqli_close($connection);
    }

    public function getRoomNameAndPower($fname,$rname)
    {//will obtain Room Name, Floor Name and Power of Room
        $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          //run the store procedure
          $result = mysqli_query($connection,"CALL sp_roomPowerConsumption('$fname','$rname')") or die("Query fail room power: " . mysqli_error());
          $row = mysqli_fetch_row($result);

          if ($row[2]==NULL) 
          {  //if power consumption is null, replace it with 0
            $row[2]=0;
          }
             $RoomObject = new Room($row[0],$row[1],$row[2]);//floor-name, Room-name, Power
             $appArray= RoomMaster::getAppliancesOfRoom($fname,$rname);//now call the function that returns set of appliances in a room
             $RoomObject->getAllAppliancesInRoom($RoomObject,$appArray);//update the Room Object by sending it array of appliances
          return $RoomObject;
          //return $rname;
          mysqli_close($connection);
          
    }     

}
?>
