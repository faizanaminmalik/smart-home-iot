<?php
/**
This is the main controller file that is invoked  when New Appliance page is displayed or Appliance is added 
**/
include_once("model/AddNewApplianceModel.php"); 
include_once("model/FloorMaster.php");  
 
class AddNewApplianceController 
{
     public $model; 
     public $floors;          //Will be used to create an object of FloorMaster that will be later used to return all Floor Names to be displayed on form
     			//
     public $responseForView;//Will contain message(Success or error) that will be sent to the user
     public $responseType; //type of message (Success or danger) will be used for bootstrap alert type
     public $responseTag;     //Bold Tagline that appears on GUI with the above response string
     public $infoForView;     //returs information about appliance that was added
     public $infoType;
     public $infoTag;
     public $infoNumber;      //tells user the pin number of appliance
     function __construct()
     {
           $this->model = new AddNewApplianceModel();   
           $this->floors = new FloorMaster();  //FloorMaster object is created, it contains functions that are to be used below   
     	    
     }

     public function invoke()  
     {  
     	$floor='';
          //Check if The form is being submitted or if it is being displayed...
          if (isset($_POST['aName']))//Here form is being submitted, thus we need to obtain the value that was inserted into form
          {
               $aName=$_POST['aName'];
               $aType=$_POST['aType'];
               $aPower=$_POST['power'];
               $floor=$_POST['floor'];
               $room=$_POST['room'];
               $response = $this->model->addNewAppliance($aName, $aType, $aPower, $floor, $room);
               if($response==-2)//database error
               {
                    $responseForView='New Appliance Could Not be Added. Please Try Again';
                    $responseType='alert-danger';
                    $responseTag='Aww Snap!';
               }
               elseif($response==0) //if 0 is returned, it means Appliance Name Already exists 
               {
                    $responseForView='This Appliance Name Already Exists in This Room. You Should Use Another Name.';
                    $responseType='alert-danger';
                    $responseTag='Not Again!';
               }
               elseif($response==-1) //if -1 is returned, it means No pin is available 
               {
                    $responseForView='The Maximum Limit of Appliances has already Reached. New Appliances Cannot be added.';
                    $responseType='alert-danger';
                    $responseTag='Sorry!';
               }
               else//if any other number is returned by model, then the new data was successfully entered in database
               {
                    $responseForView='New Appliance Has Been Added Successfully';
                    $responseType='alert-success';
                    $responseTag='Well Done!';
                    $infoForView='This Appliance Was Added on PIN number : ';
                    $infoType='alert-info'; 
                    $infoTag='Heads Up!';
                    $_POST['test']=$response;
               }
          }
          //populate Dropdown for Floors
         
          //$FloorModel=new FloorMaster();
          $floorsArray = $this->floors->getAllFloors();
          
          include 'view/addNewAppliance.php'; 
     }  

}
?>