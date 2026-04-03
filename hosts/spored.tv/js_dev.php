<?php

if ( Ini_Get ( 'newrelic.enabled' ) === '1' )
{
	NewRelic_Ignore_Transaction ();
	NewRelic_Disable_Autorum ();
}

Error_Reporting ( E_ALL );
Ini_Set ( 'display_errors', 'on' );

$jsFile = ( IsSet ( $_GET['f'] ) == true ? $_GET['f'] : null );
if ( $jsFile == null || $jsFile == '' )
	Die ( 'no' );

$questionMarkPos = StrPos ( $jsFile, '?' );
if ( $questionMarkPos !== false )
	$jsFile = SubStr ( $jsFile, 0, StrPos ( $jsFile, '?' ) );

Define ( 'BASE_DIR', $_SERVER['SERVER_ROOT'] . '/' );
Define ( 'APP_DIR', BASE_DIR . 'app/' );
Define ( 'SYS_DIR', BASE_DIR . 'sys/' );
Define ( 'CORE_DIR', BASE_DIR . 'core/' );

Require ( CORE_DIR . 'core.php' );

$core = new Core ();
$core->Setup ( Array ( APP_DIR, SYS_DIR, CORE_DIR ) );

if ( StrPos ( $jsFile, '.php' ) !== false )
	$realFileName = Str_Replace ( '.php', '', $jsFile );
else
	$realFileName = $jsFile;

$jsContent = '';
if ( File_Exists ( Config::Get ( 'common', 'path', 'Js' ) . $realFileName ) == true )
{
	if ( StrPos ( $jsFile, '.php' ) !== false )
	{
		$l = Language::Factory ( 'javascript' );
		$urlBuilderClassName = Config::Get ( 'common', 'UrlBuilderName' );
		$url = new $urlBuilderClassName ( Config::Get ( 'common', 'url' ), Config::Get ( 'url' ), Config::Get ( 'routes', 'ParametersMap' ) );

		Ob_Start ();
		Include ( Config::Get ( 'common', 'path', 'Js' ) . $realFileName );
		$jsContent = Ob_Get_Contents ();
		Ob_Clean ();
	}
	else
		$jsContent = File_Get_Contents ( Config::Get ( 'common', 'path', 'Js' ) . $realFileName );
}
else
	Die ();

Header ( 'Content-type: application/x-javascript; charset=utf-8' );

echo $jsContent;

?>