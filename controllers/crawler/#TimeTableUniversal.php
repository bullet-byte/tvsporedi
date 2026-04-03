<?php

// crwaler controler to get tv schedule forUniversal
// by Tine Koloini, july 14, 2016 č
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableUniversal/StartCrawlers

class crawler_TimeTableUniversal_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 10 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 10
	public function UniversalChannelAction ( $StationId )
	{
		$XmlUrl = 'http://www.universalchannel.si/schedule/';
		$this->crawlUniversal ( $StationId, $XmlUrl );
	}	

	// CRAWLER SETTINGS
	protected function crawlUniversal ( $StationId, $XmlUrl )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$htmlUrl = $XmlUrl;

		$dynXPath = '//div[@class="inner-container"]/div[@class="schedule-row summary-item"]';
		
		$dynData = Array (
			'time' => Array (
				'xpath' => 'div[@class="program-time schedule-cell"]',
				'required' => true
			),
			'title' => Array (
				'xpath' => 'div[@class="program-info schedule-cell"]/h4',
				'required' => false
			),
			'title2' => Array (
				'xpath' => 'div[@class="program-info schedule-cell"]/h4/a',
				'required' => false
			),			
			'subtitle' => Array (
				'xpath' => 'div[@class="program-info schedule-cell"]/p',
				'required' => false
			),
			'description' => Array (
				'xpath' => 'div[@class="program-info schedule-cell"]/div[@class="program-synopsis summary"]/p',
				'required' => false
			)				
		);

		$currentDate = Date ( 'Y-m-d' );
		
		for ( $i = 0; $i < 7; $i++ )
		{
			try
			{
				@$dyn = new DynFetcher ( $htmlUrl . $currentDate );
				
				$items = $dyn->find ( $dynXPath, $dynData );
						
				$itemsCount = Count ( $items );
				
				if ( $itemsCount == 0 )
				{
					if ( $i == 0 )
						$this->informFailure ( $StationId, 'Universal Channel crawler error', $currentDate );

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
					$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbLink = '';
					
					// time
					if ( IsSet ( $item['time'] ) === true )
					{
						$time = $item['time'];
						$time = date("H:i", strtotime($time));
					}
										
					//title
					if ( IsSet ( $item['title'] ) === true )
						$title = ( new spored )->ChangeSomeUtfCharacters ( $item['title'] );
						
					//title
					if ( IsSet ( $item['title2'] ) === true )
						$title = ( new spored )->ChangeSomeUtfCharacters ( $item['title2'] );						
						
					$title = str_replace ( ' Season', ', Sezona', $title );
					
					// original title
					if ( IsSet ( $item['subtitle'] ) === true && trim ( $item['subtitle'] ) != '' )
					{
						if ( $title != '' )
							$descriptionPart1 = $title . ', ' . ( new spored )->ChangeSomeUtfCharacters ( $item['subtitle'] );
						else
							$descriptionPart1 = ( new spored )->ChangeSomeUtfCharacters ( $item['subtitle'] );
					}
					
					// description
					if ( IsSet ( $item['description'] ) === true )
						$descriptionPart5 = ( new spored )->ChangeSomeUtfCharacters ( $item['description'] );
						
					//make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = true );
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
		Mail ( 'error@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>