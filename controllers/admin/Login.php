<?php

class admin_Login_Controller extends Base_Controller
{
	public function DefaultAction ()
	{
		if ( $this->user->IsLoggedIn () === true )
			$this->response->HttpsRedirect ( $this->urlConfig['Base'] . 'action/admin_Base/Default' );

		$view = new View ( 'admin/login', $this );

		$error = false;
		
		if ( $this->request->Post ( 'btnLogin' ) !== null )
		{
			$txtUserName = Trim ( $this->request->Post ( 'txtUserName' ) );
			$txtPassword = Trim ( $this->request->Post ( 'txtPassword' ) );

			if ( $txtUserName === '' || $txtPassword === '' )
				$error = true;
			else if ( $this->user->LogUserIn ( $txtUserName, $txtPassword ) === false )
				$error = true;
			else
				$this->response->HttpsRedirect ( $this->urlConfig['Base'] . 'action/admin_Base/Default' );
		}

		$view->Set ( 'Error', $error );

		return $view->Display ();
	}
}

?>