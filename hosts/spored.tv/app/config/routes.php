<?php

$config = Array ();

$config['Static'] = Array (
	'save-stations-order-list' => Array ( 'controller' => 'Default', 'action' => 'SaveStationsOrderList' ),
	'get-stations-order-list' => Array ( 'controller' => 'Default', 'action' => 'GetStationsOrderList' ),
	'redirect-to-search-results' => Array ( 'controller' => 'Search', 'action' => 'RedirectToSearchResults' ),
	'test' => Array ( 'controller' => 'Test' ),
	'admin' => Array ( 'controller' => 'admin_Base' ),
	'index.php' => Array ( 'controller' => 'Default' ),
	'vsi-sporedi' => Array ( 'controller' => 'Default', 'action' => 'ListAllChannels' ),
	'filmi/' => Array ( 'controller' => 'movies_Movies', 'action' => 'ShowMovieIndex'  ),
	'getad' => Array ( 'controller' => 'Ads' )
);

$config['Regex'] = Array (
	'spored\/(.*)\/([0-9]+)-([0-9]+)-([0-9]+)' => Array ( 'controller' => 'Search' ),
	'spored\/(.*)' => Array ( 'controller' => 'Search' ),
	'program\/(.*)\/([0-9]+)' => Array ( 'controller' => 'timetable_Program' ),
	'filmi\/(.*)\/(.*)\/([0-9]+)\/' => Array ( 'controller' => 'movies_Movies' ),
	'(.*)\/([0-9]+)-([0-9]+)-([0-9]+)' => Array ( 'controller' => 'timetable_TimeTableList' ),
	'(.*)\/' => Array ( 'controller' => 'timetable_TimeTableList' )
);

$config['ParametersMap'] = Array (
);

?>
