<?php
/**
This is the main controller file that is invoked  when New floor page is displayed or floor is added 
**/
include_once("model/AddNewFloorModel.php");  
class AddNewFloorController 
{
     public $model;           //used to create AddNewfloor Model Object
     public $responseForView;//Will contain message(Success or error) that will be sent to the user
     public $responseType; //type of message (Success or danger) will be used for bootstrap alert type
     public $responseTag;     //Bold Tagline that appears on GUI with the above response string
     function __construct()
     {
           $this->model = new AddNewFloorModel();      
     }

     public function invoke()  
     {  
          //Check if The form is being submitted or if it is being displayed...
          if (isset($_POST['floor']))//Here form is being submitted, thus we need to obtain the value that was inserted into form
          {
               $fName=$_POST['floor'];
               $response = $this->model->addNewFloor($fName);
               if($response==-1)
               {
                    $responseForView='New Floor Could Not be Added. Please Try Again';
                    $responseType='alert-danger';
                    $responseTag='Aww Snap!';
               }
               elseif($response==0) //if 0 is returned, it means Floor Name Already exists 
               {
                    $responseForView='This Floor Name Already Exists. You Should Use Another Name.';
                    $responseType='alert-danger';
                    $responseTag='Not Again!';
               }
               else//if 1 is returned by model, then the new data was successfully entered in database
               {
                    $responseForView='New Floor Has Been Added Successfully';
                    $responseType='alert-success';
                    $responseTag='Well Done!';
               }
          } 
          include 'view/addNewFloor.php'; 
     }  
}
?>