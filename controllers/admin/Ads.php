<?php

class admin_Ads_Controller extends admin_Base_Controller
{
	public function DefaultAction ()
	{
		$view = new View ( 'admin/ads', $this );

		$codes = ads::GetPositions ();

		if ( $this->request->Post ( 'btnSave' ) !== null )
		{
			Config::DbSet ( 'enable_ads', $this->request->Post ( 'enable_ads' ) );

			foreach ( $codes as $k => $v )
			{
				Config::DbSet ( 'ads_' . $v . '_code', $this->request->Post ( 'ads_' . $v . '_code' ) );
				Config::DbSet ( 'ads_' . $v . '_iframe', ( $this->request->Post ( 'ads_' . $v . '_iframe' ) !== null ? '1' : '0' ) );
				Config::DbSet ( 'ads_' . $v . '_show', ( $this->request->Post ( 'ads_' . $v . '_show' ) !== null ? '1' : '0' ) );
				Config::DbSet ( 'ads_' . $v . '_width', $this->request->Post ( 'ads_' . $v . '_width' ) );
				Config::DbSet ( 'ads_' . $v . '_height', $this->request->Post ( 'ads_' . $v . '_height' ) );
			}
		}

		$view->Set ( 'Codes', $codes );

		return $this->Display ( $view );
	}
}

?>