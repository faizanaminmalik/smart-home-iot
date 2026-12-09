<?php

include("config.php"); 
class AddNewFloorModel {  
    public function addNewFloor($floor)  //Receives Floor Name from Controller Class
    {  
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
          {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          else //call SP and Pass Floor Name as Argument
          {
            /**$result=mysqli_query($connection,"CALL sp_addFloor('$floor')"); //or die("Query fail: " . mysqli_error());
            if(!$result)
              return 0;
            else
              return 1;**/
              $result = mysqli_query($connection,"SELECT sf_addFloor('$floor')");// or die("Query fail2: " . mysqli_error());
              if(!$result)
              {
                return -1;//means if any error occured in database
              }
              else
              {
                $row = mysqli_fetch_row($result);//row contains  1 or 0
                if ($row[0]==0) 
                {
                  return 0;
                } 
                else 
                {
                  return 1;
                }
              }
              
          } 
    }        
}  
?>