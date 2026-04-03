<?php

class User
{
	protected $isLoggedIn = false;
	protected $userName;
	protected $session;
	protected $request;

	public function __construct ()
	{
		$this->session = Session::GetInstance ();
		$this->request = Request::GetInstance ();

		// check if user is already logged in
		if ( $this->session->Get ( 'user' ) != null )
		{
			// collect user's data from the session
			$this->isLoggedIn = true;
			$this->populateFromSession ();
		}
	}

	public function IsLoggedIn ()
	{
		return $this->isLoggedIn;
	}

	public function GetUserName ()
	{
		return $this->userName;
	}

	public function populateFromSession ()
	{
		$userData = $this->session->Get ( 'user' );

		$this->userName = $userData['user_name'];
	}

	public function LogUserIn ( $UserName, $Password )
	{
		return $this->_LogUserIn ( $UserName, $Password );
	}

	protected function _LogUserIn ( $UserName, $Password )
	{
		if ( $UserName === Config::Get ( 'common', 'Admin', 'username' ) && $Password === Config::Get ( 'common', 'Admin', 'password' ) )
		{
			// first put the data into session, so we can populate properties from there
			Session_Regenerate_Id ();
			$userSession = Array (
				'user_name' => $UserName,
			);

			$this->session->Set ( 'user', $userSession );
			$this->isLoggedIn = true;
			$this->populateFromSession ();

			return true;
		}
		else
			return false;
	}
}

?>