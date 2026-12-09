<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="smart-home" content="development" />
    <meta name="keyword" content="slick, flat, dashboard, bootstrap, admin, template, theme, responsive, fluid, retina" />
    <meta name="description" content="" />
    <link rel="shortcut icon" href="javascript:;" type="image/png">

    <title>Floors | Smart Home Using IoT</title>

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
                    Floors
                </h3>
                <span class="sub-title">These are the Floors of your Home</span>
            </div>
            <!-- page head end-->

            <!--body wrapper start-->
            <div class="wrapper">
                <!--state overview start-->
                
                <!--state overview end-->
                <div class="row">
                    <?php
                        $status; //will contain textual translation (checked or unchecked) for switch status
                        //var_dump($floorObjects);
                        foreach ($floorsObjects as $floor) //$floorsObjects is Array of Floor objects in controller
                        {
                            //var_dump($floor);
                            //echo $floor->floorName;
                            $floorName=$floor->floorName;   //essential...used to populate rooms in a particular floor, used ahead
                          echo' <div class="col-md-4 col-sm-6">
                                <section class="panel col-md-12 col-sm-12">
                                    <header class="panel-heading head-border col-md-12 col-sm-12">
                                        <div id="header-heading" class="col-md-6 col-sm-6">
                                           <b> '.$floor->floorName.'</b>
                                        </div>
                                        <div id="header-switch" class="col-md-6 col-sm-6">
                                            <input name="'.$floor->floorName.'" type="checkbox" class="js-switch2" onchange="changeit(this);" ';
                                            if($floor->status==1)
                                                $status="checked";
                                            else
                                                $status="unchecked";
                                            echo $status .'/>
                                        </div> 
                                        
                                        <div class="row">
                                            
                                                <span class="col-md-8 col-sm-8 fa fa-desktop power-details"><span class="power-details-text" id="OnAppsText"> '.$floor->totalOnApps.' Appliances On</span></span>
                                                <span class="col-md-4 col-sm-4 fa fa-tachometer power-details"><span class="power-details-text"> '.$floor->power.' KW</span></span>';
                                            //echo var_dump($num);
                                            
                                                
                                        echo'</div>
                                    </header>';
                                    
                                    foreach ($$floorName as $name ) {//$$floorName is an array and is dynamically named as its floor's Name and contains all rooms of that floor..e.g it looks like this actually ------> $GroundFloor=array('bathroom', 'bedroom', 'balcony')
                                        echo'<div class="panel-body w-setting col-md-12 col-sm-12 rooms">
                                        <div class="col-md-6 col-sm-6">
                                            '.$name.'
                                        </div>
                                        <div class="col-md-6 col-sm-6">
                                            <span class="power-details-room"><span> '.$roomApps["$name"].' Appliances On</span></span>
                                        </div></div>
                                    ';}
                                        
                                    echo'
                                </section>
                            </div>
                         '; 
                         } 
                         
                         
                         
                    ?>
              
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
    var floorName=element.name; //appNum will contain the Appliance ID (Pin Number) which will be passed to the PHP function and also to the stored procedure
            $.ajax
            ({
                type: "POST",
                url: "../floorSwitch.php",
                data: "fname=" + floorName,
                success: function(msg)
                {
                    alert( "Information: Operated " + floorName);//only for debugging purposes..will be removed later on
                window.location = location.href;
                }

            }); 
            
}
</script>

</body>
</html>
