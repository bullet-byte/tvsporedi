<?php

class Ads_Controller extends Base_Controller
{
	public function DefaultAction ()
	{
		$position = $this->request->Get ( 'Position' );
		if ( In_Array ( $position, ads::GetPositions () )  === false )
			$this->raise404 ();

		return ads::GetCode ( $position, true );
	}
}

?>