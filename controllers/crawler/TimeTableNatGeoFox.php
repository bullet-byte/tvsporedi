<?php

// crwaler controler to get tv schedule for National Geographic & Fox
// by Tine Koloini, july 14, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableNatGeoFox/StartCrawlers

class crawler_TimeTableNatGeoFox_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{		
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{

			if ( $station['id'] == 6 || $station['id'] == 11 || $station['id'] == 18 || $station['id'] == 26 || $station['id'] == 39 || $station['id'] == 40 || $station['id'] == 49 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 6
	public function StarLifeAction ( $StationId )
	{
		$XmlUrl = 'https://www.starchannel-si.com/spored/starlife/';
		$this->crawlNatGeo ( $StationId, $XmlUrl );
	}

	// id = 11
	public function StarAction ( $StationId )
	{
		$XmlUrl = 'https://www.starchannel-si.com/spored/star/';
		$this->crawlNatGeo ( $StationId, $XmlUrl );
	}	

	// id = 18
	public function NatGeoAction ( $StationId )
	{
		$XmlUrl = 'https://www.natgeotv.com/si/spored/natgeo/';
		$this->crawlNatGeo ( $StationId, $XmlUrl );
	}	
	
	// id = 26
	public function StarCrimeAction ( $StationId )
	{
		$XmlUrl = 'https://www.starchannel-si.com/spored/starcrime/';
		$this->crawlNatGeo ( $StationId, $XmlUrl );
	}
	
	// id = 39
	public function NatGeoWildAction ( $StationId )
	{
		$XmlUrl = 'https://www.natgeotv.com/si/spored/nationalgeographicwild/';
		$this->crawlNatGeo ( $StationId, $XmlUrl );
	}
	
	// id = 40
	public function TwentyFourKitchenAction ( $StationId )
	{
		$XmlUrl = 'https://www.24kitchen.si/spored/';
		$this->crawlNatGeo ( $StationId, $XmlUrl );
	}	
	
	// id = 49
	public function StarMoviesAction ( $StationId )
	{
		$XmlUrl = 'https://www.starchannel-si.com/spored/starmovie/';
		$this->crawlNatGeo ( $StationId, $XmlUrl );
	}	

	// CRAWLER SETTINGS
	protected function crawlNatGeo ( $StationId, $XmlUrl, $Case = null )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$htmlUrl = $XmlUrl;
		
		
		$dynData = Array (
			'time' => Array (
				'xpath' => 'div[@class="row accordionToggle acilia-click-access"]/div[@class="large-3 medium-3 small-3 column"]/h5',
				'required' => true
			),
			'title' => Array (
				'xpath' => 'div[@class="row accordionToggle acilia-click-access"]/div[@class="large-8 medium-8 small-8 column"]/h3',
				'required' => true
			),
			'subtitle' => Array (
				'xpath' => 'div[@class="row accordionContent acilia-schedule-event-content"]/div[@class="large-8 medium-8 small-12 column description left"]/h4',
				'required' => false
			),
			'description' => Array (
				'xpath' => 'div[@class="row accordionContent acilia-schedule-event-content"]/div[@class="large-8 medium-8 small-12 column description left"]/p',
				'required' => false
			)				
		);

		$currentDate = Date ( 'Ymd' );
		
		for ( $i = 0; $i < 7; $i++ )
		{
			try
			{
				$htmlUrl = $XmlUrl . $currentDate . '#day' .  $currentDate;

				@$dyn = new DynFetcher ( $htmlUrl );

				if ( $i == 0 )
				{
					$dynXPathToday = '//ul[@class="small-12 columns accordion scheduleGrid"][1]/li[@class="acilia-schedule-event is-today"]';
					$items = $dyn->find ( $dynXPathToday, $dynData );
				}
				else
				{
					$fetchDate = Date ( 'Y-m-d', StrToTime ( $currentDate ) );				
					$dynXPathTomorrow = '//ul[@class="small-12 columns accordion scheduleGrid"][1]/li[@class="acilia-schedule-event "][@data-datetime-date="' . $fetchDate . '"]';
					$items = $dyn->find ( $dynXPathTomorrow, $dynData );
				}
				
				$itemsCount = Count ( $items );
				
				if ( $itemsCount == 0 )
				{
					if ( $i == 0 )
						$this->informFailure ( $StationId, 'NatGeo & Fox & 24Kitchen crawler error', $currentDate );

					return;
				}

				// dump exsisting data for this day
				if ( StrToTime ( $currentDate ) >= StrToTime ( Date ( 'Ymd' ) ) )
					$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
					
				// update table with last update info
				if ( $i == 0 )
					$scheduleModel->LastUpdateTimeTable ( $StationId );
					
				foreach ( $items as $key => $item )
				{
					$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbLink = '';
					
					// time
					if ( IsSet ( $item['time'] ) === true )
						$time = $item['time'];
										
					//title
					if ( IsSet ( $item['title'] ) === true )
						//$title = ( new spored )->ChangeUtfCharacters ( $item['title'] );
						$title = $item['title'];
					
					// original title
					if ( IsSet ( $item['subtitle'] ) === true )
					{
						//$descriptionPart1 = ( new spored )->ChangeUtfCharacters ( $item['subtitle'] );
						$descriptionPart1 = $item['subtitle'];
					 	$descriptionPart1 = str_replace ( ' |', ',', $descriptionPart1 );						
					}
						
					// description
					if ( IsSet ( $item['description'] ) === true )
						//$descriptionPart5 = ( new spored )->ChangeUtfCharacters ( $item['description'] );
						$descriptionPart5 = $item['description'];
						
					//make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = true );
				}			

				sleep (1);

				$currentDate = Date ( 'Ymd', StrToTime ( $currentDate ) + 60 * 60 * 24 + 1 ); // add 1 day to the current date				
			}
			
			catch ( Exception $e )
			{
			    var_dump($e->getMessage ());
				if ( $i == 1 )
					$this->informFailure ( $StationId, $e->getMessage (), $currentDate );

				return;
			}
		}	
	}
	
	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>