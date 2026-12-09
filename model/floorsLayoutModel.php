<?php  
//model file to connect to database and get list of all the appliances
include("config.php");
//include_once("model/dummy.php"); 
class floorLayoutModel {  
    public function showFloors()  
    {  
    	   //connect to database
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
    		    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
		  }
          else
          {
              //return 'Dummy text returned from Dummy Model';
              $result = mysqli_query($connection,"CALL sp_getFloors")or die("Query fail: " . mysqli_error());
              if(!$result)
              {
                return -1;//means if any error occured in database
              }
              else
              {
                while ($row = mysqli_fetch_row($result))
                {   
                    $ArrayFloors[] = $row[1];
                }
              } 
              return $ArrayFloors;
              mysqli_close($connection);
          }
		      //run the store procedure
  		    
    }          
}  
?>