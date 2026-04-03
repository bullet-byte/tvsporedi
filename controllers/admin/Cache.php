<?php

class admin_Cache_Controller extends admin_Base_Controller
{
	public function DefaultAction ()
	{
		$view = new View ( 'admin/cache', $this );

		$view->Set ( 'CacheStatus', $this->cache->GetStatistics () );

		$this->addJavaScriptFromConfig ( 'AdminCache' );

		return $this->Display ( $view );
	}

	public function ClearByTagAction ()
	{
		$tagName = $this->request->Post ( 'TagName' );
		if ( $tagName === null || $tagName === '' )
			Die ();

		$this->cache->DeleteByTag ( $tagName );
	}

	public function ClearByNameAction ()
	{
		$name = $this->request->Post ( 'Name' );
		if ( $name === null || $name === '' )
			Die ();

		$this->cache->Delete ( $name );
	}

	public function FlushAllAction ()
	{
		$this->cache->FlushAll ();
	}
}

?>