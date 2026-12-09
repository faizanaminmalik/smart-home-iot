<?php
/**
This is the main controller file that is invoked  when New Room page is displayed or Room is added 
**/
include_once("model/AddNewRoomModel.php"); 
include_once("model/FloorMaster.php");  
class AddNewRoomController 
{
     public $model; 
     public $floors;          //Will be used to create an object of FloorMaster that will be later used to return all Floor Names to be displayed on form
     public $responseForView;//Will contain message(Success or error) that will be sent to the user
     public $responseType; //type of message (Success or danger) will be used for bootstrap alert type
     public $responseTag;     //Bold Tagline that appears on GUI with the above response string
     function __construct()
     {
           $this->model = new AddNewRoomModel();   
           $this->floors = new FloorMaster();  //FloorMaster object is created, it contains functions that are to be used below   
     }

     public function invoke()  
     {  
          //Check if The form is being submitted or if it is being displayed...
          if (isset($_POST['room']))//Here form is being submitted, thus we need to obtain the value that was inserted into form
          {
               $rName=htmlentities($_POST['room']);
               $fName=$_POST['floor'];
               $response = $this->model->addNewRoom("$rName", $fName);
               if($response==-1)
               {
                    $responseForView='New Room Could Not be Added. Please Try Again';
                    $responseType='alert-danger';
                    $responseTag='Aww Snap!';
               }
               elseif($response==0) //if 0 is returned, it means Floor Name Already exists 
               {
                    $responseForView='This Room Name Already Exists in This Floor. You Should Use Another Name.';
                    $responseType='alert-danger';
                    $responseTag='Not Again!';
               }
               else//if 1 is returned by model, then the new data was successfully entered in database
               {
                    $responseForView='New Room Has Been Added Successfully';
                    $responseType='alert-success';
                    $responseTag='Well Done!';
               }
          }
          //populate Dropdown for Floors
         
          //$FloorModel=new FloorMaster();
          $floorsArray = $this->floors->getAllFloors();
          include 'view/addNewRoom.php'; 
     }  

}
?>