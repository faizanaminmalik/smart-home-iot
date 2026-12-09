<?php
//model file to connect to database and get list of all the appliances
include ("config.php");
include_once ("model/appliance.php");
class DashboardModel
{
    public function getAllAppliances()
    {
        //connect to database
        $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
        if ($mysqli->connect_errno) {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->
                connect_error;
        }
        //run the store procedure
        $result = mysqli_query($connection, "CALL sp_listOfAppliances") or die("Query fail: " .
            mysqli_error());
        //Construct an array of objects
        while ($row = mysqli_fetch_row($result)) {
            $tmpArray[] = new Appliance($row[0], $row[1], $row[2]); //Appliance class has 3 data members id, name and status
        }
        return $tmpArray;
        mysqli_close($connection);
    }
    public function getTotalPower()
    {
        $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
        if ($mysqli->connect_errno) {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->
                connect_error;
        }
        //run the store procedure
        $result = mysqli_query($connection, "SELECT sf_powerconsumption()") or die("Query fail pwr: " .mysqli_error());
        while ($row = mysqli_fetch_row($result))
          {   
             $res=$row[0];
          }
          $res2='$res';
          return $res;
          mysqli_close($connection);
    }
    public function getPowerPercent()
    {
        $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
        if ($mysqli->connect_errno) {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->
                connect_error;
        }
        //run the store procedure
        $result = mysqli_query($connection, "SELECT sf_currentUsagePercent()") or die("Query fail percent: " .mysqli_error());
        while ($row = mysqli_fetch_row($result))
          {   
             $prc=$row[0];
          }
          $prc2='$res';
          return $prc;
          mysqli_close($connection);
    }
}
?>