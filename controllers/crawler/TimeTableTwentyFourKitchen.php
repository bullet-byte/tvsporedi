<?php

// crwaler controler to get tv schedule for 24Kitchen
// by Tine Koloini, july 19, 2016 č
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTable24Kitchen/StartCrawlers

class crawler_TimeTableTwentyFourKitchen_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 40 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 40
	public function TwentyFourKitchenAction ( $StationId )
	{
		$XmlUrl = 'http://www.24kitchen.si/spored/';
		$this->crawlUniversal ( $StationId, $XmlUrl );
	}	

	// CRAWLER SETTINGS
	protected function crawlUniversal ( $StationId, $XmlUrl )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$htmlUrl = $XmlUrl;

		$dynXPath = '//div[@class="time-list"]/ul/li';
		
		$dynData = Array (
			'time' => Array (
				'xpath' => 'div[@class="left-side"]/div[@class="field-content time"]/span',
				'required' => true
			),
			'title' => Array (
				'xpath' => 'div[@class="right-side"]/div[@class="views-field views-field-title"]/strong',
				'required' => true
			),
			'description' => Array (
				'xpath' => 'div[@class="right-side"]/div[@class="views-field views-field-tfk-show-description"]/div',
				'required' => false
			)				
		);

		$currentDate = Date ( 'Ymd' );
		$fetchDate = Date ( 'dmy' );
		
		for ( $i = 0; $i < 7; $i++ )
		{
			try
			{
				@$dyn = new DynFetcher ( $htmlUrl . $fetchDate );
				
				$items = $dyn->find ( $dynXPath, $dynData );
				
				$itemsCount = Count ( $items );
				
				if ( $itemsCount == 0 )
				{
					if ( $i == 0 )
						$this->informFailure ( $StationId, '24Kitchen crawler error', $currentDate );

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
						$title = ( new spored )->ChangeSomeUtfCharacters ( $item['title'] );
						
					// description
					if ( IsSet ( $item['description'] ) === true && $item['description'] != '...' )
						$descriptionPart5 = ( new spored )->ChangeSomeUtfCharacters ( $item['description'] );
						
					//make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = false );
				}			

				$fetchDate = Date ( 'dmy', StrToTime ( $currentDate) + 60 * 60 * 24 + 1 ); // add 1 day to the fetch date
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
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>