<?php
class Appliance {  
    public $id;  
    public $name;  
    public $status;  
    public $masterStatus;//used to enable or disable Appliance switch
    public $type;
    public $power;
    public $roomName;
    public $floorName;
    public function __construct($id, $name, $status, $masterStatus=1,$type='null',$power=0,$roomName='null',$floorName='null')    
    {
    	$this->id = $id;    
        $this->name = $name;    
        $this->status = $status;  
        $this->masterStatus=$masterStatus;
        $this->type=$type;
        $this->power=$power;
        $this->roomName=$roomName;
        $this->floorName=$floorName; 
    }   
    /*public function __construct($id, $name, $type, $power=1,$roomName='null',$floorName='null') //for APPLIANCE INFO TABLE 
    {
    	$this->id = $id;    
        $this->name = $name;    
        $this->status = $status;  
        $this->masterStatus=$masterStatus;
        $this->type=$type;
        $this->power=$power;
        $this->roomName=$roomName;
        $this->floorName=$floorName; 
    } */

  
}  
?>