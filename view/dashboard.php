<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="smart-home" content="development" />
    <meta name="keyword" content="slick, flat, dashboard, bootstrap, admin, template, theme, responsive, fluid, retina" />
    <meta name="description" content="" />
    <link rel="shortcut icon" href="javascript:;" type="image/png">

    <title>Smart Home Using IoT</title>

    <!--easy pie chart-->
    <link href="js/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css" media="screen" />

    

    <!--jquery-ui-->
    <link href="js/jquery-ui/jquery-ui-1.10.1.custom.min.css" rel="stylesheet" />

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
                <h1>
                    Dashboard
                </h1>
                <span class="sub-title">Welcome to Smarthome dashboard</span>
            </div>
            <!-- page head end-->

            <!--body wrapper start-->
            <div class="wrapper">
                <!--state overview start-->
                
                <!--state overview end-->

                

                

                <div class="row">
                    
                    <div class="col-md-0">
                        <section class="6panel">
                        
                        </section>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <section class="panel">
                            <header class="panel-heading head-border">
                                Appliances
                            </header>
                            <div class="panel-body w-setting">
                                <ul class="team-list chat-list-side info statistics border-less-list setting-list">
                                
                                    <?php 
                                    //$apps is the array defined in controller/dashboard.php that contains list of all the appliances
                                     foreach ($apps as $name => $app)  
                                     {  
                                        $astatus;//astatus will be used for checkbox status
                                        if($app->status=='1')
                                        {
                                            $astatus="checked";
                                        }
                                        else
                                        {
                                            $astatus="unchecked";
                                        }
                                        echo 
                                        '<li>
                                            <div class="inline">
                                                <span class="name">'.$app->name.
                                                '</span>
                                            </div>
                                            <span class="thumb-small">
                                                <input type="checkbox" name="'.$app->id.'" class="js-switch col-md-6 " onchange="changeit(this);" id="'.$app->id.'" '.$astatus.'/>
                                                
                                            </span>
                                        </li>';  
                                    } //for each loop ends           
                                    ?>    
                                </ul>
                            </div>
                        </section>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <section class="panel">
                            <div class="panel-body cpu-graph" id="PowerGraph">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="c-info">
                                            <h3>Power Usage</h3>
                                            <p>here we will display the readings  from the power meter!!!</p>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="easy-pie-chart">
                                            <div class="percentage-light" data-percent="<?php echo $per; ?>"><span><?php echo $pwr; ?>W</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="col-md-6 col-lg-6 col-sm-6">
                        <section class="panel">
                            <div class="panel-body weather-widget">
                                <div class="weather-state">
                                    <span class="weather-icon">
                                        <i class="fa fa-adjust"></i>
                                    </span>

                                    <span class="weather-type">Temperature</span>
                                </div>
                                <div class="weather-info">
                                    <span class="degree">13</span>
                                    <span class="weather-city">Current Temperature Inside Home</span>
                                    <div class="switch-btn">
                                        <input type="checkbox" class="js-switch-small-green " checked>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="col-md-6 col-lg-6">
                    <section class="panel">
                        <header class="panel-heading head-border">
                            RFID notifications
                            <span class="tools pull-right">
                                <a class="fa fa-repeat box-refresh" href="javascript:;"></a>
                            </span>
                        </header>
                        <div class="noti-information notification-menu">
                            <!--notification info start-->
                            <div class="notification-list mail-list not-list">
                                <a href="javascript:;" class="single-mail">
                                        <span class="icon bg-primary">
                                            <i class="fa fa-envelope-o"></i>
                                        </span>
                                    <span class="purple-color">Feroz Rah</span> entered the house
                                    <p>
                                        <small>Just Now</small>
                                    </p>
                                        <span class="read tooltips" data-original-title="Mark as Unread" data-toggle="tooltip" data-placement="left">
                                            <i class="fa fa-circle-o"></i>
                                        </span>
                                </a>
                                <a href="javascript:;" class="single-mail">
                                        <span class="icon bg-success">
                                            <i class="fa fa-comments-o"></i>
                                        </span>
                                    <span class="red-color">Suhail hussain</span> left the house
                                    <p>
                                        <small>30 Mins Ago</small>
                                    </p>
                                        <span class="read tooltips" data-original-title="Mark as Unread" data-toggle="tooltip" data-placement="left">
                                            <i class="fa fa-circle-o"></i>
                                        </span>
                                </a>
                                <a href="javascript:;" class="single-mail">
                                        <span class="icon bg-warning">
                                            <i class="fa fa-comments-o"></i>
                                        </span>
                                        <span class="red-color">Faizan Malik </span>inside the house
                                    <p>
                                        <small> since 2 Days </small>
                                    </p>
                                        <span class="read tooltips" data-original-title="Mark as Unread" data-toggle="tooltip" data-placement="left">
                                            <i class="fa fa-circle-o"></i>
                                        </span>
                                </a>
                                <a href="javascript:;" class="single-mail">
                                        <span class="icon bg-dark">
                                           <i class="fa fa-database"></i>
                                        </span>
                                    <span class="red-color">Yawar Haneef</span> outside the home
                                    <p>
                                        <small>1 Week Ago</small>
                                    </p>
                                        <span class="un-read tooltips" data-original-title="Mark as Read" data-toggle="tooltip" data-placement="left">
                                            <i class="fa fa-circle"></i>
                                        </span>
                                </a>
                                <a href="javascript:;" class="single-mail">
                                        <span class="icon bg-danger">
                                            <i class="fa fa-warning"></i>
                                        </span>
                                    <strong>Server Failed Notification</strong>

                                    <p>
                                        <small>10 Days Ago</small>
                                    </p>
                                        <span class="un-read tooltips" data-original-title="Mark as Read" data-toggle="tooltip" data-placement="left">
                                            <i class="fa fa-circle"></i>
                                        </span>
                                </a>

                                <a href="javascript:;" class="single-mail text-center">
                                    View All Notification
                                </a>

                            </div>
                            <!--notification info end-->
                        </div>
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
    var appNum=element.name; //appNum will contain the Appliance ID (Pin Number) which will be passed to the PHP function and also to the stored procedure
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
function loadPowerDiv(){
  $("#PowerGraph").load("dashboard.php");
}
setInterval(function(){loadPowerDiv()}, 5000);
</script>
</body>
</html>
