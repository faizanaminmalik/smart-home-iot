<?php
/**This model file will turn the Appliance on or off and has 2 main jobs :
  1. Toggle status field in appliance table to reflect changed value
  2. Execute python script for corresponding action
**/
include("config.php");
//include_once("model/appliance.php"); 
class AppModel {  
    public function turnAppOnOff($aid)  
    {  
    	   $aidint=intval($aid);
    	   //connect to database
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
          {
    		    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
		      }
		      //call the function
  		    $result = mysqli_query($connection,"SELECT sf_turnapplianceonoff($aid)") or die("Query fail2: " . mysqli_error());
		      $row = mysqli_fetch_row($result);//row contains new status whether 1 or 0
  		    if ($row[0]==0) 
          {
  			     exec("sudo python /var/www/html/scripts/turnOff.py $aidint");
  		    } 
          else 
          {
  			     exec("sudo python /var/www/html/scripts/turnOn.py $aidint");
  		    }
    }        
}  
?>