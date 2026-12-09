<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="smart-home" content="development" />
    <meta name="keyword" content="slick, flat, dashboard, bootstrap, admin, template, theme, responsive, fluid, retina" />
    <meta name="description" content="" />
    <link rel="shortcut icon" href="javascript:;" type="image/png">

    <title>Rooms | Smart Home Using IoT</title>

    <!--easy pie chart-->
    <link href="js/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css" media="screen" />

    

    <!--jquery-ui-->
    <link href="js/jquery-ui/jquery-ui-1.10.1.custom.min.css" rel="stylesheet" />

   <!--switchery-->
    <link href="js/switchery/switchery.css" rel="stylesheet" type="text/css" media="screen" />

    <!--common style-->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/style-responsive.css" rel="stylesheet">
    


    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->
    <script src="js/tether.min.js"></script>
</head>

<body class="sticky-header">

    <section>
        <!-- sidebar left start-->
        <?php
             include 'sidebar_left.php'; 
        ?>
        <!-- sidebar left end-->

        <!-- body content start-->
        <div class="body-content" >

            <!-- header section start-->
            <?php
             include 'header-section.php'; 
            ?>
            <!-- header section end-->

            <!-- page head start-->
            <div class="page-head">
                <h3>
                    Rooms
                </h3>
                <span class="sub-title">These are the Rooms of your Home</span>
            </div>
            <!-- page head end-->

            <!--body wrapper start-->
            <div class="wrapper">
                <!--state overview start-->
                
                <!--state overview end-->
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <h4>Display Preferences </h4>
                        <form>
                            <select>
                            <option>Show All Rooms</option>
                            </select>
                        </form><br>
                        <?php //echo date("D M d, Y G:i a"); ?>
                    </div> 
                </div>
                <div class="row">       
                        <?php
                        $astatus='';
                        $mode='';
                        $tip='';
                                //var_dump($roomDetails);
                        foreach ($roomDetails as $Room) {
                            echo '

                               
                                    <div class="col-md-4 col-sm-6 col-xs-12">
                                        <section class="panel col-md-12 col-sm-12 col-xs-12">
                                            <header class="panel-heading head-border col-md-12 col-sm-12 col-xs-12">
                                                <div id="header-heading" class="col-md-6 col-sm-6 col-xs-6">
                                                <b>'.$Room->roomName.'</b>
                                                </div>
                                               
                                                <div class="col-md-6 col-sm-6 col-xs-6">
                                                    <span class="lock-user fa fa-lock"><span class="lock-user-text">Yawar</span></span>
                                                </div>
                                                <div class="row">
                                            
                                                    <span class="col-md-8 col-sm-8 col-xs-8 fa fa-building power-details"><span class="power-details-text"> '.$Room->floorName.'</span></span>
                                                    <span class="col-md-4 col-sm-4 col-xs-4 fa fa-tachometer power-details"><span class="power-details-text"> '.$Room->power.' KW</span></span>
                                            
                                                </div>
                                            </header>';
                                            //foreach ($roomDetails as $room) {

                                                foreach ($Room->appliances as  $app) {
                                                    if($app->status==1)
                                                    {
                                                      $astatus='checked';  
                                                     }
                                                     else
                                                     {
                                                        $astatus='unchecked';
                                                     }
                                                     if($app->masterStatus==1)
                                                     {
                                                        $mode='enabled';
                                                        $tip='';
                                                     }
                                                     else
                                                     {
                                                        $mode='disabled';
                                                        $tip='data-toggle="tooltip" data-placement="top" title="Main Floor Switch is Turned OFF"';
                                                     }
                                                    echo'
                                            <div class="panel-body w-setting col-md-12 col-sm-12 col-xs-12 rooms">
                                                <div class="col-md-6 col-sm-6 col-xs-6">
                                                    '.$app->name.'
                                                </div>
                                                <div '.$tip.'class="col-md-6 col-sm-6 col-xs-6 red-tooltip">
                                                    <input '.$mode.' type="checkbox" name="'.$app->name.'" class="js-switch" onchange="changeit(this);" id="'.$app->id.'" '.$astatus.'/>
                                                </div>
                                            </div>';
                                        }
                                   // }
                                            echo'
                                        </section>
                                  

                                </div>';}
                                
                     ?>
                     
              <div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      ...
    </div>
  </div>
</div>
                    <div class="col-md-4">
                        <section class="panel">

                        </section>
                    </div>

                </div>
           


            </div>
            <!--body wrapper end-->


            <!--footer section start-->
            <footer>
                2016 &copy; SmartHome.
            </footer>
            <!--footer section end-->


            <!-- Right Slidebar start -->
            
            <!-- Right Slidebar end -->

        </div>
        <!-- body content end-->
    </section>



<!-- Placed js at the end of the document so the pages load faster -->
<script src="js/jquery-1.10.2.min.js"></script>

<!--jquery-ui-->
<script src="js/jquery-ui/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
<script src="js/tether.min.js"></script>
<script src="js/jquery-migrate.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/modernizr.min.js"></script>

<!--Nice Scroll-->
<script src="js/jquery.nicescroll.js" type="text/javascript"></script>

<!--right slidebar-->


<!--switchery-->
<script src="js/switchery/switchery.min.js"></script>
<script src="js/switchery/switchery-init.js"></script>


<!--easy pie chart-->
<script src="js/jquery-easy-pie-chart/jquery.easy-pie-chart.js"></script>
<script src="js/easy-pie-chart.js"></script>
<script src="js/scripts.js"></script>
<script type="text/javascript">
function changeit(element)
{
    var appNum=element.id; //appNum will contain the Appliance ID (Pin Number) which will be passed to the PHP function and also to the stored procedure
            $.ajax
            ({
                type: "POST",
                url: "../turnOnOff.php",
                data: "num=" + appNum,
                success: function(msg)
                {
                    window.location = location.href;
                    //alert( "Information: Operated" + appNum);//only for debugging purposes..will be removed later on
                }

            }); 
}
</script>
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>
</body>
</html>
