<?php

if ( Ini_Get ( 'newrelic.enabled' ) === '1' )
{
	NewRelic_Ignore_Transaction ();
	NewRelic_Disable_Autorum ();
}

Error_Reporting ( E_ALL );
Ini_Set ( 'display_errors', 'on' );

$cssFile = ( IsSet ( $_GET['f'] ) == true ? $_GET['f'] : null );
if ( $cssFile == null || $cssFile == '' )
	Die ( 'no' );

$cssFile = SubStr ( $cssFile, 0, StrPos ( $cssFile, '?' ) );

Define ( 'BASE_DIR', $_SERVER['SERVER_ROOT'] . '/' );

$cssContent = '';
if ( File_Exists ( BASE_DIR . 'css/' . $cssFile ) == true )
{
	$tmpCssFile = BASE_DIR . 'tmp/' . Md5 ( $cssFile ) . '.css';
	Exec ( '/usr/local/bin/sass ' . BASE_DIR . 'css/' . $cssFile . ' ' . $tmpCssFile );
	$cssContent = File_Get_Contents ( $tmpCssFile );
	UnLink ( $tmpCssFile );
}
else
	Die ( 'no' );

Header ( 'Content-type: text/css' );

echo $cssContent;

?>