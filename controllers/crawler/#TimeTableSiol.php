<?php

// crwaler controler to get tv schedule for siol website
// by Tine Koloini, july 14, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableSiol/StartCrawlers

class crawler_TimeTableSiol_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 22 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 22
	public function EurosportAction ( $StationId )
	{
		$XmlUrl = 'http://tv-spored.siol.net/kanal/eurosport/datum/';
		$this->crawlSiol ( $StationId, $XmlUrl );
	}	

	// CRAWLER SETTINGS
	protected function crawlSiol ( $StationId, $XmlUrl )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$htmlUrl = $XmlUrl;

		$dynXPath = '//div[@class="table-list-rows"]/a[@class="row"]';
		
		$dynData = Array (
			'time' => Array (
				'xpath' => 'div[@class="col-1"]',
				'required' => true
			),
			'title' => Array (
				'xpath' => 'div[@class="col-9"]',
				'required' => false
			)			
		);

		$currentDate = Date ( 'Ymd' );
		
		for ( $i = 0; $i < 5; $i++ )
		{
			try
			{
				@$dyn = new DynFetcher ( $htmlUrl . $currentDate );
				
				$items = $dyn->find ( $dynXPath, $dynData );
					
				$itemsCount = Count ( $items );
				
				if ( $itemsCount == 0 )
				{
					if ( $i == 0 )
						$this->informFailure ( $StationId, 'Siol crawler error', $currentDate );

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
					{
						$time = $item['time'];
						$time = date("H:i", strtotime($time));
					}
										
					//title
					if ( IsSet ( $item['title'] ) === true )
						$title = ( new spored )->ChangeUtfCharacters ( $item['title'] );
						
					//make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $PartialOnly = false );
				}			

				$currentDate = Date ( 'Ymd', StrToTime ( $currentDate ) + 60 * 60 * 24 + 1 ); // add 1 day to the current date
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
		Mail ( 'erroraps@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>