<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="smart-home" content="development" />
    <meta name="keyword" content="slick, flat, dashboard, bootstrap, admin, template, theme, responsive, fluid, retina" />
    <meta name="description" content="" />
    <link rel="shortcut icon" href="javascript:;" type="image/png">

    <title>Add New Room | Smart Home Using IoT</title>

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
                    Add a New Room
                </h3>
                <span class="sub-title">Provide the Details below to Add a new Room</span>
            </div>
            <!-- page head end-->
             <!--body wrapper start-->
            <div class="wrapper">

            <?php 
                if (isset($_POST['room']))
                {
                    echo '<div class="row alert-div">
                <div class="col-md-12 ">
                    <div class="alert '.$responseType.'">
                        <a class="close" data-dismiss="alert">×</a>
                            <strong>'.$responseTag.'</strong> '. $responseForView.'.
                    </div>
                       
                </div>    

            </div>';
                }
            ?>
            <div class="row">
                <div class="col-md-12">
                    <section class="panel">
                        <header class="panel-heading">
                            Add New Room
                        </header>
                        <div class="panel-body">
                            <form id="wizard-validation-form" method="POST" action="#">
                                <div>
                                    <section class="col-md-12">
                                        <div class="form-group clearfix">
                                            <label class="col-lg-2 control-label " for="room">Room Name * </label>
                                            <div class="col-lg-10">
                                                <input  id="rName" name="room" type="text" class="required form-control">

                                            </div>
                                        </div>
                                        
                                        <div class="form-group clearfix">
                                            <label class="col-lg-2 control-label " for="floor">Select Floor *</label>
                                            <div class="col-lg-10">
                                                <select name="floor" class="required form-control">
                                                         <option ></option>
                                                         <?php foreach ($floorsArray as $name )//$floorsArray is present in Controller
                                                            {
                                                                echo '<option value="'.$name.'">'.$name.'</option>';
                                                            }
                                                         ?>
      
                                                 </select>
                                            </div>
                                        </div>
                                        <div class="form-group clearfix">
                                            <label class="col-lg-12 control-label ">(*) Mandatory</label>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-info" style="float:right;">Submit</button>
                                        
                                    </section>
                                </div>
                            </form>
                            
                        </div>
                    </section>

                </div>

            </div>

            </div>
            <!--body wrapper end-->


            <!--body wrapper start-->
            <div class="wrapper">
                

                

                

                

                

                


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
<script src="js/jquery-migrate.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/modernizr.min.js"></script>

<!--Nice Scroll-->
<script src="js/jquery.nicescroll.js" type="text/javascript"></script>

<!--right slidebar-->
<script src="js/slidebars.min.js"></script>

<!--switchery-->
<script src="js/switchery/switchery.min.js"></script>
<script src="js/switchery/switchery-init.js"></script>

<!--Sparkline Chart-->
<script src="js/sparkline/jquery.sparkline.js"></script>
<script src="js/sparkline/sparkline-init.js"></script>

<!--Form Validation-->
<script src="js/bootstrap-validator.min.js" type="text/javascript"></script>

<!--Form Wizard-->
<script src="js/jquery.steps.min.js" type="text/javascript"></script>
<script src="js/jquery.validate.min.js" type="text/javascript"></script>

<!--wizard initialization-->
<script src="js/wizard-init.js" type="text/javascript"></script>

<!--common scripts for all pages-->
<script src="js/scripts.js"></script>

</body>
</html>
