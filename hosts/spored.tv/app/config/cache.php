<?php

$config = Array ();

$config['Servers'] = Array ();

if ( IsSet ( $_SERVER['CODENV'] ) === true && $_SERVER['CODENV'] !== 'staging' && $_SERVER['CODENV'] !== 'www' )
{
	$config['Servers'][] = Array (
		'host' => '127.0.0.1',
		'port' => 11211 // TODO - setup dev memcache
	);
	
	$config['DisableCaching'] = true;
}
else
{
	$config['Servers'][] = Array (
		'host' => '127.0.0.1',
		'port' => 11211
	);
	
	$config['DisableCaching'] = false;
}

$config['UseCompression'] = 0; // or set to MEMCACHE_COMPRESSED to use compression
$config['Prefix'] = 'www_sporedtv';

?>
