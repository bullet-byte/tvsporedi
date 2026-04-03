<?php

// crwaler controler to get tv schedule for amis website
// by Tine Koloini, july 15, 2016 č
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableAmis/StartCrawlers

class crawler_TimeTableAmis_Controller extends Cli_Controller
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
		$XmlUrl = 'http://tv.amis.net/tv-spored/spored-po-programu?date=';
		$ChannelId = 49;
		$this->crawlAmis ( $StationId, $XmlUrl, $ChannelId );
	}	
	
	// CRAWLER SETTINGS
	protected function crawlAmis ( $StationId, $XmlUrl, $ChannelId )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$htmlUrl = $XmlUrl;

		$dynXPath = '//div[@id="sbp-epg-data"]//div';
			
		$dynData = Array (
			'time' => Array (
				'xpath' => 'p[@class="time"]',
				'required' => true
			),
			'title' => Array (
				'xpath' => 'p[@class="title"]',
				'required' => true
			)		
		);		
		
		$currentDate = Date ( 'Y-m-d' );
		
		for ( $i = 0; $i < 5; $i++ )
		{
			try
			{
				@$dyn = new DynFetcher ( $htmlUrl . $currentDate . '&channel=' . $ChannelId );

				$items = $dyn->find ( $dynXPath, $dynData );
				
				$itemsCount = Count ( $items );
				
				if ( $itemsCount == 0 )
				{
					if ( $i == 0 )
						 $this->informFailure ( $StationId, 'Amis crawler error', $currentDate );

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
						
					//make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = false );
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