<?php
/**This model file will turn the Appliance on or off and has 2 main jobs :
  1. Toggle status field in appliance table to reflect changed value
  2. Execute python script for corresponding action
**/
include("config.php");
//include_once("model/appliance.php"); 
class AddNewApplianceModel {  
    public function addNewAppliance($aname, $atype, $apower, $afloor, $aroom)  
    {  
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
          {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          else
          {
            $result = mysqli_query($connection,"SELECT sf_addAppliance('$aname','$atype','$apower','$afloor','$aroom')");// or die("Query fail2: " . mysqli_error());
             // $result = mysqli_query($connection,"SELECT sf_addRoom('$apower','$afloor')");
              if(!$result)
              {
                return -2;//means if any error occured in database
              }
              else
              {
                $row = mysqli_fetch_row($result);//row contains  1 or 0
                //$val=$row[1];
                if ($row[0]==0) 
                {
                  return 0;//0 means failed to add a new appliance
                } 
                else 
                {
                  return $row[0];     //returns PIN number on successful adding
                }
              }
          }
          
          mysqli_close($connection);
    }        
}  
?>