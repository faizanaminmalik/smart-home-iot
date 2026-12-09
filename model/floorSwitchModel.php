<?php
/**This model file will turn the Floor on or off and has 2 main jobs :
  1. Toggle MasterSwitch field in floor table to reflect changed value
  2. Execute python script for corresponding action
**/
include("config.php");
//include_once("model/appliance.php"); 
class FloorSwitchModel {  
  //public $applianceArray[];
    public function turnFloorOnOff($fname)  
    {  
    	   //$aidint=intval($aid);
    	   //connect to database
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
          {
    		    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
		      }
		      //call the function
  		    $result = mysqli_query($connection,"CALL sp_changeFloorMasterSwitch('$fname')") or die("Query fail2: " . mysqli_error());
		      while($row = mysqli_fetch_row($result))
          {
              $val=$row[0];
              exec("sudo python /var/www/html/scripts/turnOff.py $val");

          }
          //$applianceArray=5;
          //exec("sudo python /var/www/html/scripts/turnFloorOff.py $applianceArray");
          //row contains new status whether 1 or 0
  		    /**if ($row[0]==0) 
          {
  			     exec("sudo python /var/www/html/scripts/turnOff.py $aidint");
  		    } 
          else 
          {
  			     exec("sudo python /var/www/html/scripts/turnOn.py $aidint");
  		    }**/
          mysql_close($connection);
    }        
}  
?>