<?php
$Rnames= array('bedroom', 'bathroom', 'office');
$values= array(5,8,10);

for ($i=0; $i <3 ; $i++) { 
  $room[$Rnames[i]]=$values[i];
}

//echo $room[1];
print_r($room); 
?>