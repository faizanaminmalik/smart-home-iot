<?php
class Floor
{
	public $floorName;
	public $status;
	public $totalOnApps;
	public $power;

	public function __Construct($fname,$sts,$total,$pwr)
	{
		$this->floorName=$fname;
		$this->status=$sts;
		$this->totalOnApps=$total;
		$this->power=$pwr;
	}
}
?>