<?php
include("config.php");
include("model/Floor.php");
class FloorMaster
{
	public function getAllFloors()  
    {  
         //connect to database
         $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          //run the store procedure
          $result = mysqli_query($connection,"CALL sp_getFloors") or die("Query fail: " . mysqli_error());
          //Construct an array of objects
          while ($row = mysqli_fetch_row($result))
          {   
             $tmpArray[] = $row[1];
          }
          return $tmpArray;
          mysqli_close($connection);
    }   

    public function getInfoForFloorLayout($floorName)
    {
      $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          $result=mysqli_query($connection,"CALL sp_floorLayoutInfo('$floorName')") or die("Query fail total Appliances Floor: " . mysqli_error());
          while ($row = mysqli_fetch_row($result))
          {   
              if($row[3]==Null)// NULL is returned from DB if There is 0 power consumption
              {
                $row[3]=0;  //explicitly write 0 in Place of NULL, such that 0 will be inserted into POwer attribute and will be displayed on view
              }
              $floorObj = new Floor($row[0], $row[1], $row[2], $row[3]);//Row[0]=Floor Name, Row[1]=Power status. Row[2]= Number of ON appliances, Row[3]= POwer consumed by floor
          }
          return $floorObj;
          mysqli_close($connection);
    }
  /*  public function getNumberOfOnAppliances($floorName)
    {
      $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
        $FloorAppCount = mysqli_query($connection,"SELECT sf_totalApplianceCountFloor('$floorName')") or die("Query fail total Appliances Floor: " . mysqli_error());
        while ($row = mysqli_fetch_row($FloorAppCount))
          {   
             $AppCount[] = $row[0];
          }
          return $AppCount;
        //return $FloorAppCount;
        mysqli_close($connection);
    }    

    public function getFloorStatus($floorName)
    {
      $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
        $FloorStatus = mysqli_query($connection,"SELECT sf_getMasterSwitch('$floorName')") or die("Query fail status: " . mysqli_error());
        while ($row = mysqli_fetch_row($FloorStatus))
          {   
             $Status[] = $row[0];
          }
          return $Status;
        //return $FloorAppCount;
        mysqli_close($connection);
    }  

    public function getFloorPower($floorName)
    {
      $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
        $FloorPower = mysqli_query($connection,"SELECT sf_floorPower('$floorName')") or die("Query fail power: " . mysqli_error());
        while ($row = mysqli_fetch_row($FloorPower))
          {   
             $Power[] = $row[0];
          }

          
          if ($Power[0]==NULL)
            return '0';
          else
          return $Power;
        //return $FloorAppCount;
        mysqli_close($connection);
    }  

    

    public function getFloorNamesAndStatus()
    {
      $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
         if ($mysqli->connect_errno) 
         {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
          }
          $result=mysqli_query($connection,"CALL sp_getFloorMasterSwitch") or die("Query fail floor name and status: " . mysqli_error());
          /**while ($row = mysqli_fetch_row($result))
          {   
             $floorArray[] =$row[0] $row[1]; //= new Floor($row[0], $row[1], $row[2], $row[3]);//Appliance class has 3 data members id, name and status
          }
          return $floorArray;/
          return $result;
    }
    
**/
}
?>
