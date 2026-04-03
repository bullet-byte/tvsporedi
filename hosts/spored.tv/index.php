<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

//phpinfo();

// front controller for HTTP requests
Define ('BASE_DIR', $_SERVER['DOCUMENT_ROOT'] . '/');
Define ( 'APP_DIR', BASE_DIR . '/app/' );
Define ( 'SYS_DIR', BASE_DIR . 'sys/' );
Define ( 'CORE_DIR', BASE_DIR . '/core/' );

Require ( CORE_DIR . 'core.php' );
$core = new Core ();
$core->Setup ( Array ( APP_DIR, SYS_DIR, CORE_DIR ) );

$staticRoutes = Config::Get ( 'routes', 'Static' );
$regexRoutes = Config::Get ( 'routes', 'Regex' );
$parametersMap = Config::Get ( 'routes', 'ParametersMap' );
	
Registry::Set ( 'core', $core );
Registry::Set ( 'ParametersMap', $parametersMap );

$output = '';
$httpRouter = new HttpRouter ( $staticRoutes, $regexRoutes, $parametersMap );

try
{
	$output = $core->ProccessRequest ( $httpRouter );
}
catch ( Exception $e )
{

	print_r($e); //die;
	if ( IsSet ( $_SERVER['CODENV'] ) === true && $_SERVER['CODENV'] !== 'www' )
		Debug ( $e->getMessage () );
	else
		Include ( BASE_DIR . '500.php' );
}

echo $output;

function Mb_UcFirst ( $String )
{
	return Mb_StrToUpper ( Mb_SubStr ( $String, 0, 1 ) ) . Mb_SubStr ( $String, 1 );
}

function Debug ( $Str )
{
	echo '<pre>';
	Print_r ( $Str );
	echo '</pre>';
}

?>
