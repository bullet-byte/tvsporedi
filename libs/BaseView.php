<?php

class BaseView extends View_Core
{
	public function __construct ( $ViewName, Base_Controller $Controller )
	{
		parent::__construct ( $ViewName );

		$this->c = $Controller;
	}

	// Base_Controller
	protected $c;
}

?>