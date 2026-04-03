<?php

class admin_Base_Controller extends Base_Controller
{
	public function __construct ()
	{
		parent::__construct ();

		if ( $this->user->IsLoggedIn () === false )
			$this->response->HttpsRedirect ( $this->urlConfig['Base'] . 'action/admin_Login/Default' );

		$this->mainTemplate = 'admin/template';
	}

	public function DefaultAction ()
	{
		$view = new View ( 'admin/index', $this );

		$q = Array (
			'I\'m afraid I can\'t let you do that, Dave.',
			'Answer to Life, the Universe, and Everything is 42',
			'Shake your spear at shakespeare!',
			'Frankly, my dear, I don\'t give a damn.',
			'God is real, unless declared integer.',
			'Infinite dreams I can\'t deny them ... Infinity is hard to comprehend',
			'Who enters my domain?',
			'I\'m coming to getcha',
			'Send me money send me green, Heaven you will meet, Make a contribution and you\'ll get a better seat',
			'Hereeeee\'s Johnny!'
		);

		$view->Set ( 'Quote', $q[Rand(0, Count ( $q ) - 1)] );

		return $this->Display ( $view );
	}
}

?>