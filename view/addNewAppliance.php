<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="smart-home" content="development" />
    <meta name="keyword" content="slick, flat, dashboard, bootstrap, admin, template, theme, responsive, fluid, retina" />
    <meta name="description" content="" />
    <link rel="shortcut icon" href="javascript:;" type="image/png">

    <title>Add New Appliance | Smart Home Using IoT</title>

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
                    Add a New Appliance
                </h3>
                <span class="sub-title">Provide the Details below to Add a new Appliance</span>
            </div>
            <!-- page head end-->
             <!--body wrapper start-->
            <div class="wrapper">

             <?php 
                if (isset($_POST['floor']))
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
            <?php 
                if (isset($_POST['test']))
                {
                    echo '<div class="row alert-div">
                <div class="col-md-12 ">
                    <div class="alert '.$infoType.'">
                        <a class="close" data-dismiss="alert">×</a>
                            <strong>'.$infoTag.'</strong> '. $infoForView . ''.$_POST['test'].'.
                    </div>
                       
                </div>    

            </div>';
                }
            ?>
            <div class="row">
                <div class="col-md-12">
                    <section class="panel">
                        <header class="panel-heading">
                            Add Appliance
                        </header>
                        <div class="panel-body">
                            <form id="wizard-validation-form" method="POST" action="#">
                                <div>
                                    <section class="col-md-12">
                                        <div class="form-group clearfix">
                                            <label class="col-lg-2 control-label " for="aName">Appliance Name * </label>
                                            <div class="col-lg-10">
                                                <input  id="aName" name="aName" type="text" class="required form-control">

                                            </div>
                                        </div>
                                        <div class="form-group clearfix">
                                            <label class="col-lg-2 control-label " for="password"> Appliance Type *</label>
                                            <div class="col-lg-10">
                                                <select name="aType" class="required form-control">
                                                         <option ></option>
                                                         <option value="Lighting">Lighting</option>
                                                         <option value="Entertainment">Entertainment</option>
                                                         <option value="Cooking">Cooking</option>
                                                         <option value="Cooking">Cooking</option>
                                                         <option value="Cooling">Cooling</option>
                                                         <option value="Water Heater/ Cooler">Water Heater/ Cooler</option>
                                                         <option value="Computing/ Networking Device">Computing/ Networking Device</option>
                                                 </select>
                                            </div>
                                        </div>
                                        <div class="form-group clearfix">
                                            <label class="col-lg-2 control-label " for="power">Power Consumption(kwh) *</label>
                                            <div class="col-lg-10">
                                                <input id="pConsume" name="power" type="number" class="required form-control">

                                            </div>
                                        </div>
                                        <div class="form-group clearfix">
                                            <label class="col-lg-2 control-label " for="floor">Select Floor *</label>
                                            <div class="col-lg-10">
                                                <select name="floor" class="required form-control" onchange="listRooms(this);">
                                                         <option ></option>
                                                         <?php foreach ($floorsArray as $name )//$floorsArray is present in Controller
                                                            {
                                                                echo '<option value="'.$name.'" >'.$name.'</option>';
                                                            }
                                                         ?>
                                                 </select>
                                            </div>
                                        </div>
                                        <div class="form-group clearfix">
                                            <label class="col-lg-2 control-label " for="room">Select Room*</label>
                                            <div class="col-lg-10">
                                                <select name="room" id="roomDiv" class="required form-control">
                                                    <!--Here Option tags will be populated dynamically based on Floor Name. It will be done using a AJAX call at the bottom of this file  -->
                                                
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
<script type="text/javascript">
function listRooms(element)
{
    var fname=element.value; //fname will contain flooor name that will be passed as an argument to PHP script to obtain Rooms in that floor. and the Rooms fropdown will be populated.
            $.ajax
            ({
                type: "POST",
                url: "/listRooms.php",  //script to call that returns HTML Code to populate the dropdown list of rooms
                data: "floor=" + fname, //arguments to be passed to script ie Floor Name
                success: function(msg) //msg will obtain the HTML code that is used to populate the dropdown menu
                {
                     //$("#roomDiv").html('');
                    //alert( "Information: Operated" + msg );//only for debugging purposes..will be removed later on
                    $("#roomDiv").html(msg); //roomDiv is the id of Room's SELECT tag and here we append the HTML code obtained and thus list will be populated
                }
            }); 
}
</script>
</body>
</html>
