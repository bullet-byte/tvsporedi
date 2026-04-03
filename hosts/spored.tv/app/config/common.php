<?php

$config = Array ();

$config['Dev'] = false;
if ( IsSet ( $_SERVER['CODENV'] ) === true && $_SERVER['CODENV'] !== 'www' && $_SERVER['CODENV'] !== 'staging' )
	$config['Dev'] = true;

$config['url'] = Array ();

/* HTTPS */
if ( IsSet ( $_SERVER['CODENV'] ) === true )
{
	$config['url']['Base'] = 'https://spored.tv/';

	if ( $_SERVER['CODENV'] === 'www' || $_SERVER['CODENV'] === 'staging' )
		$config['url']['Static'] = 'https://s.spored.tv/';
	else
		$config['url']['Static'] = 'https://s.' . $_SERVER['CODENV'] .'.spored.tv/';
}
else
{
	$config['url']['Base'] = 'https://spored.tv/';
	$config['url']['Static'] = 'https://s.spored.tv/';
}
/* END HTTPS */

$config['url']['JustDomain'] = 'spored.tv';
$config['url']['StaticImages'] = $config['url']['Static'] . '';
$config['url']['ImdbImages'] = $config['url']['Static'] . 'imdb/';
$config['url']['ImdbImagesTwitterFacebook'] = $config['url']['Static'] . 'imdbTwitterFacebook/';
$config['url']['SiteMaps'] = $config['url']['Base'] . 'sitemaps/';
$config['url']['SysImages'] = $config['url']['StaticImages'] . 'sys/';
$config['url']['StationImages'] = $config['url']['SysImages'] . 'programs/';

$config['path'] = Array ();

$config['path']['Base'] = '/home/spored/spored/hosts/spored.tv/';
if ( IsSet ( $_SERVER['CODENV'] ) === true && $_SERVER['CODENV'] !== 'www' )
{
	if ( $_SERVER['CODENV'] === 'staging' )
		$config['path']['Base'] = '/home/spored/spored/hosts/spored.tv/';
	else
		$config['path']['Base'] = '/home/' . $_SERVER['CODENV'] . '/dev/spored/hosts/spored.tv/';
}

$config['path']['Js'] = $config['path']['Base'] . 'js/';
$config['path']['SiteMaps'] = $config['path']['Base'] . 'sitemaps/';
$config['path']['ImdbImages'] = $config['path']['Base'] . 'static/imdb/';
$config['path']['ImdbImagesTwitterFacebook'] = $config['path']['Base'] . 'static/imdbTwitterFacebook/';
$config['lang'] = Array ();
$config['lang']['EnvLocale'] = 'sl_SI.UTF-8';
$config['lang']['Locale'] = 'sl';
$config['lang']['Path'] = $config['path']['Base'] . 'app/lang/';
$config['lang']['GlobalReplaces'] = Array (
	'SITE_NAME' => 'spored.tv',
	'DOMAIN' => 'spored.tv'
);

// don't forget to escape (\') single apostrophes or replace them with double apostrophes (")
$config['Admin'] = Array (
	'username' => 'administrator',
	'password' => '9nIpo$tiCa3'
);

$config['UrlBuilderName'] = 'SporedUrl';
$config['GlobalAnalytics'] = true;

//Facebook Posting
$config['FbAppId'] = '346605898678'; // get it here https://developers.facebook.com/apps/346605898678/settings/basic/
$config['FbAppSecret'] = '382d15758a29cec520535aeb35a282c8'; // get it here https://developers.facebook.com/apps/346605898678/settings/basic/
$config['FbPageId'] = '338101953965'; // get it here https://www.facebook.com/pg/spored.tv/about/?ref=page_internal

?>
