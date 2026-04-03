<?php

/*
	Helper class for ads
*/
class ads
{
	public static function GetPositions ()
	{
		return Array ( 'b160', 'b728', 'b300', 'b300index' );
	}

	public static function AreAdsEnabled ()
	{
		return ( Config::DbGet ( 'enable_ads' ) == '1' ? true : false );
	}

	public static function GetCode ( $Position, $ForceNoIframe = false )
	{
		if ( self::AreAdsEnabled () === false || Config::DbGet ( 'ads_' . $Position . '_show' ) === '0' )
			return null;

		$request = Request::GetInstance ();

		if ( Config::DbGet ( 'ads_' . $Position . '_iframe' ) === '1' && $ForceNoIframe === false )
			return '<iframe src="' . Config::Get ( 'common', 'url', 'Base' ) . 'getad?Position=' . $Position . '&amp;ref=http://' . $request->Server ( 'HTTP_HOST' ) . $request->Server ( 'REQUEST_URI' ) . '" marginwidth="0" marginheight="0" frameborder="0" scrolling="no" width="' . Config::DbGet ( 'ads_' . $Position . '_width' ) . '" height="' . Config::DbGet ( 'ads_' . $Position . '_height' ) . '"></iframe>';

		return Config::DbGet ( 'ads_' . $Position . '_code' );
	}
}

?>