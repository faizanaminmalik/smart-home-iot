<?php  
//model file to connect to database and get list of all the appliances
include("config.php");
//include_once("model/dummy.php"); 
class dummyModel {  
    public function dummy()  
    {  
    	   //connect to database
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
    		    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
		  }
          else
          {
            return 'Dummy text returned from Dummy Model';
          }
		      //run the store procedure
  		    
    }          
}  
?>