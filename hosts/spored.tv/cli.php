<?php

// front controller for CLI (cron) requests

Ini_Set ( 'display_errors', 'on' );
Error_Reporting ( E_ALL );
Date_Default_TimeZone_Set ( 'Europe/Ljubljana' );

$argv = isset($_SERVER['argv'])?$_SERVER['argv']:"";
$argCount = Count ( $argv );

if ( $argCount < 3 )
	Die ( "Usage: php cli.php CODENV ROUTE|action controller/action\n" );

$_SERVER['CODENV'] = $argv[1];

Define ( 'BASE_DIR', $_SERVER['PWD'] . '/' );
Define ( 'APP_DIR', BASE_DIR . 'app/' );
Define ( 'SYS_DIR', BASE_DIR . 'sys/' );

Define('CORE_DIR', '/home/spored/core/'); // Adjusted to the absolute path

Require ( CORE_DIR . 'core.php' );

// pattern start / and end /is are added automatically
$routes = Array (
);

$core = new Core ();
$core->Setup (
	Array (
		APP_DIR,
		SYS_DIR,
		CORE_DIR
	)
);

Registry::Set ( 'core', $core );

$cliRouter = new CliRouter ( $routes, null, null );
echo $core->ProccessRequest ( $cliRouter );

?>