<?php  
//model file to connect to database and get list of all the appliances
include("config.php");
include("model/appliance.php");
//include_once("model/dummy.php"); 
class ApplianceTableModel {  
    public function displayApplianceTable()  
    {  
    	   //connect to database
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
          {
    		    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
		      }
          else
          {
            $result = mysqli_query($connection,"CALL sp_applianceInfo") or die("Query fail appliane info: " . mysqli_error());
            while ($row = mysqli_fetch_row($result))
            {   
              if ($row[2]==0) {
                $row[2]='Off';
              }
              else
              {
                $row[2]='ON';
              }
              $tmpArray[] = new Appliance($row[0], $row[1],$row[2],'null', $row[3], $row[4], $row[5], $row[6]);//null,null is sent to the Appliance constructor as we only need some details
              //row[0]=appliance id, row[1]=appliance name, row[2]=type, row[3]=power, row[4]=room name, row[5]=floor name
            }
              return $tmpArray;
              mysqli_close($connection);
          }
    }          
}  
?>