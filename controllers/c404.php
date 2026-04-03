<?php

class c404_Controller extends Base_Controller
{
	public function DefaultAction ()
	{
		$this->raise404 ();
		//$view = new View ( 'c404', $this );

		//return $this->Display ( $view );
	}
}

?>