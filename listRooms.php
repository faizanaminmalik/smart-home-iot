<?php
include_once("model/RoomMaster.php");
$floor=$_POST['floor'];
$rooms = new RoomMaster();
$roomsArray =$rooms->getAllRooms($floor);
//echo $roomsArray;
//echo 'tested';
foreach ($roomsArray as $name )//$floorsArray is present in Controller
 {
    echo '<option value="'.$name.'">'.$name.'</option>';
 }
?>
                                                       