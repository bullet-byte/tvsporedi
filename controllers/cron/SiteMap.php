<?php
//č <- leave this here
class cron_SiteMap_Controller extends Cli_Controller
{
	public function __construct ()
	{
		parent::__construct ();
	}

	public function SiteMapsAction ()
	{
		Ini_Set ( 'memory_limit', '512M' );

		require_once '/home/spored/spored/libs/maps/SiteGenerator.php';

		// START
		$currentDate = Date ( 'c' );
		$sm = new maps_SiteGenerator ( Config::Get ( 'common', 'path', 'SiteMaps' ), Config::Get ( 'common', 'url', 'SiteMaps' ), maps_Generator::WRITE_PLAIN );
		$sm->Start ();		
		
		// MAIN SITEMAP-> SITEMAP 1
			// INDEX
			$sm->AddItem ( new maps_SiteItem ( Config::Get ( 'common', 'url', 'Base' ), $currentDate, maps_Item::CHANGE_HOURLY, '1.0' ) );		
			
			// ALLSTATIONS LIST 
			$sm->AddItem ( new maps_SiteItem ( Config::Get ( 'common', 'url', 'Base' ) . 'vsi-sporedi', $currentDate, maps_Item::CHANGE_DAILY, '0.9' ) );
			
			// STATIONS
			$sorterModel = Core::LoadModel ( 'Sorter' );
			$stations = $sorterModel->SortStations ( Core::LoadModel ( 'stations_Stations' )->GetAllStationsForSitemaps () );
			
			$y = count (  $stations );
			
			for ( $x = 0; $x < $y; $x++ ) 
			{
				//last update time from database
				if ( $stations[$x]['last_update'] != null )
					$currentDate = $stations[$x]['last_update'];
				else
					$currentDate = Date ( 'c' );
					
				$sm->AddItem ( new maps_SiteItem ( Config::Get ( 'common', 'url', 'Base' ) . $stations[$x]['url_title'] . '/', $currentDate, maps_Item::CHANGE_HOURLY, '0.8' ) );
				
			}
			
		$sm->End ();
		
		require_once '/home/spored/spored/libs/maps/ImageGenerator.php';

		// MOVIES SITEMAP WITH IMAGES-> SITEMAP 2
		$sm = new maps_ImageGenerator ( Config::Get ( 'common', 'path', 'SiteMaps' ), Config::Get ( 'common', 'url', 'SiteMaps' ), maps_Generator::WRITE_PLAIN );
		$sm->StartAtTwo ();
			
			// ALLMOVIES LIST 
			$sm->AddItem ( new maps_NormalSiteItem ( Config::Get ( 'common', 'url', 'Base' ) . 'filmi/', $currentDate, maps_Item::CHANGE_DAILY, '0.9' ) );
			
			// MOVIES
			$moviesModel = Core::LoadModel ( 'movies_Movie' );
			$allMovies = $moviesModel->GetAllMoviesForSitemaps ( );	
			
			$y = count (  $allMovies );
			for ( $x = 0; $x < $y - 1; $x++ ) 
			{
				$movieUrl = Config::Get ( 'common', 'url', 'Base' ) . 'filmi/' . $allMovies[$x]['imdb_year'] . '/' . $allMovies[$x]['url'] . '/' . $allMovies[$x]['movie_id'] . '/';
				$imageUrl = Config::Get ( 'common', 'url', 'Static' ) . 'imdb/' . $allMovies[$x]['imdb_year'] . '/' . $allMovies[$x]['imdb_id'] . '.jpg';
				$imageTitle = $allMovies[$x]['slo_title'] . ' - ' . $allMovies[$x]['imdb_title'];
				$sm->AddItem ( new maps_SiteItemWithImage ( $movieUrl, date ('c', $allMovies[$x]['imdb_lastupdate'] ), maps_Item::CHANGE_WEEKLY, '0.8', $imageUrl, $imageTitle ) );
			}
			
		// END
		$sm->End ();
	}	
}

?>