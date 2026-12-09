<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="smart-home" content="development" />
    <meta name="keyword" content="slick, flat, dashboard, bootstrap, admin, template, theme, responsive, fluid, retina" />
    <meta name="description" content="" />
    <link rel="shortcut icon" href="javascript:;" type="image/png">

    <title>Dummy | Smart Home Using IoT</title>

    <!--easy pie chart-->
    <link href="js/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css" media="screen" />

    

    <!--jquery-ui-->
    <link href="js/jquery-ui/jquery-ui-1.10.1.custom.min.css" rel="stylesheet" />

   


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
                    Dummy
                </h3>
                <span class="sub-title">Welcome to Smarthome dummy</span>
            </div>
            <!-- page head end-->

            <!--body wrapper start-->
            <div class="wrapper">
                <!--state overview start-->
                
                <!--state overview end-->
                <div class="row">
                    
                    <div class="col-md-4">
                        <section class="panel">
                            <header class="panel-heading head-border">
                                Dummy Header
                            </header>
                            <div class="panel-body w-setting">
                                <?php
                                echo $dummyText;
                            ?>
                            </div>
                        </section>
                        
                    </div>
                    
                    <div class="col-md-4">
                        <section class="panel">
                        </section>
                    </div>

                    <div class="col-md-4">
                        <section class="panel">
                        </section>
                    </div>

                </div>
           


            </div>
            <div class="row">
                <div class="col-lg-12">
                    <section class="panel">
                        <header class="panel-heading head-border">
                            Appliances Table
                        </header>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Code</th>
                                    <th>Company</th>
                                    <th>Price</th>
                                    <th>Change</th>
                                    <th>High</th>
                                    <th>Low</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>AA</td>
                                    <td>Vector Lab</td>
                                    <td>$ 12123</td>
                                    <td>-0.01</td>
                                    <td>$1.39</td>
                                    <td>$2.39   </td>
                                </tr>
                                <tr>
                                    <th scope="row">2</th>
                                    <td>BB</td>
                                    <td>Flat Lab</td>
                                    <td>$ 2342</td>
                                    <td>+1.04</td>
                                    <td>$2.43</td>
                                    <td>$1.39</td>
                                </tr>
                                <tr>
                                    <th scope="row">3</th>
                                    <td>CC</td>
                                    <td>Metro Lab</td>
                                    <td>$ 4565</td>
                                    <td>-0.3</td>
                                    <td>$3.32</td>
                                    <td>$1.59</td>
                                </tr>
                                <tr>
                                    <th scope="row">4</th>
                                    <td>DD</td>
                                    <td>Flat Lab</td>
                                    <td>$ 12123</td>
                                    <td>-0.01</td>
                                    <td>$1.39</td>
                                    <td>$2.39   </td>
                                </tr>
                                <tr>
                                    <th scope="row">5</th>
                                    <td>EE</td>
                                    <td>Admin Lab</td>
                                    <td>$ 2342</td>
                                    <td>+1.04</td>
                                    <td>$2.43</td>
                                    <td>$1.39</td>
                                </tr>
                                <tr>
                                    <th scope="row">6</th>
                                    <td>FF</td>
                                    <td>Slick Lab</td>
                                    <td>$ 4565</td>
                                    <td>-0.3</td>
                                    <td>$3.32</td>
                                    <td>$1.59</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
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


</body>
</html>
