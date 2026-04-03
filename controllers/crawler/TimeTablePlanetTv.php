<?php

// crwaler controler to get tv schedule for RTVSLO
// by Tine Koloini, july 12, 2016 č
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTablePlanetTv/StartCrawlers

class crawler_TimeTablePlanetTv_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 30 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 30
	public function PlanetTvAction ( $StationId )
	{
		$XmlUrl = 'http://www.planet.si/tv/spored.html';
		$this->crawlPlanetTv ( $StationId, $XmlUrl );
	}	
	
	// CRAWLER SETTINGS
	protected function crawlPlanetTv ( $StationId, $XmlUrl )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$htmlUrl = $XmlUrl;

		// we start with tomorrows schedule since today does not have items that were already broadcasted
		$currentDate = Date ( 'Y-m-d' );
		$currentDate = Date ( 'Y-m-d', StrToTime ( $currentDate ) + 60 * 60 * 24 + 1 );
		
		for ( $i = 0; $i < 6; $i++ )
		{
			// which table from website we take, we skip the first one
			$tableOrder = $i + 2;			
			
			try
			{
				$dynXPath = '//div[@class="tv-schedule-content"][1]/section[@class="tv-schedule-daily"][' . $tableOrder . ']/ul/li/div[@class="grid"][1]';
				
				$dynData = Array (
					'time' => Array (
						'xpath' => 'div[@class="col span_3_of_7"][1]/div[@class="grid"][1]/div[@class="col span_1_of_3"]/time',
						'required' => true
					),
					'title' => Array (
						'xpath' => 'div[@class="col span_4_of_7"][1]/h3',
						'required' => true
					),
					'description' => Array (
						'xpath' => 'div[@class="col span_4_of_7"][1]/div[@class="show-info"][1]/p[2]',
						'required' => false
					),
					'episodeDescription' => Array (
						'xpath' => 'div[@class="col span_4_of_7"][1]/div[@class="show-info"][1]/p[1]',
						'required' => false
					),					
					'originalTitle' => Array (
						'xpath' => 'div[@class="col span_4_of_7"][1]/h4',
						'required' => false
					),
					'originalSubTitle' => Array (
						'xpath' => 'div[@class="col span_4_of_7"][1]/span[@class="show-type"]',
						'required' => false
					)					
				);
		
				@$dyn = new DynFetcher ( $htmlUrl );
				@$items = $dyn->find ( $dynXPath, $dynData );
		
				$itemsCount = Count ( $items );
				
				if ( $itemsCount == 0 )
				{
					if ( $i == 0 )
						$this->informFailure ( $StationId, 'Planet TV crawler error', $currentDate );

					return;
				}

				// dump exsisting data for this day
				if ( StrToTime ( $currentDate ) >= StrToTime ( Date ( 'Y-m-d' ) ) )
					$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
					
				// update table with last update info
				if ( $i == 0 )
					$scheduleModel->LastUpdateTimeTable ( $StationId );
					
				foreach ( $items as $key => $item )
				{
					$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbData = '';
					
					$isThisMovie = false;
					
					// time
					if ( IsSet ( $item['time'] ) === true )
						$time = $item['time'];
					
					//title
					if ( IsSet ( $item['title'] ) === true )
					{
						$title = $item['title'];		
					}		
					
					// original title
					if ( IsSet ( $item['originalTitle'] ) === true )
					{
						$descriptionPart1 = $item['originalTitle'];
					} 
					
					if ( IsSet ( $item['originalSubTitle'] ) === true && IsSet ( $item['originalTitle'] ) === true )
					{
						// is this a movie?
						$isThisMovie = $this->IsThisMovie ( $item['originalSubTitle'] );
					
						if ( $isThisMovie == true )
						{
							// get year from string
							$Year = '';
							$Year = preg_replace("/[^0-9]/","",$item['originalSubTitle']);
							
							// go to imdb and get movie data
							$imdbData = null;
							$imdbData = $this->GetImdbInfoFromTitle ( $descriptionPart1, $Year );
												
							// add to the title
							$title = $this->AddMovieToTitle ( $title );
						}

						// make it nice
						$originalSubTitle = $item['originalSubTitle'];
						$originalSubTitle = trim ( $originalSubTitle );  // remove spaces
						$originalSubTitle = rtrim ( $originalSubTitle, ',' );  // remove last comma
						
						if ( $descriptionPart1 != '' )
							$descriptionPart1 = $descriptionPart1 . ', ' . $originalSubTitle;
						else
							$descriptionPart1 = $originalSubTitle;
					}
						
					//episode description
					if ( IsSet ( $item['episodeDescription'] ) === true )
					{
						$descriptionPart5 =	'<span class="Intro">'. $item['episodeDescription'] . '</span>';
					}	
					
					//description
					if ( IsSet ( $item['description'] ) === true )
					{
						if ( $descriptionPart5 != '' )
							$descriptionPart5 =	$descriptionPart5 . $item['description'];
						else
							$descriptionPart5 = $item['description'];
							
					}
					
					//make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbData, $isThisMovie, $PartialOnly = true );
				}

				$currentDate = Date ( 'Y-m-d', StrToTime ( $currentDate ) + 60 * 60 * 24 + 1 ); // add 1 day to the current date
			}
			
			catch ( Exception $e )
			{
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