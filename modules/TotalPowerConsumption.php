<?php
include ("config.php");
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
          $prc2=$prc;
          mysqli_close($connection);



          /*$connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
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
          $res2=$res;
          
          mysqli_close($connection);*/
          $res2=300;

?>
<section class="panel">
                            <div class="panel-body cpu-graph" >
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="c-info">
                                            <h3>Power Usage</h3>
                                            <p>here we will display the readings  from the power meter!!!</p>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="easy-pie-chart">
                                            <div class="percentage-light" data-percent="<?php echo $prc2; ?>"><span> <?php echo $res2; ?>W</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>