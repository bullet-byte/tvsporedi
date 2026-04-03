<?php

// crwaler controler to get tv schedule for RTVSLO
// by Tine Koloini, july 12, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableSportKlub/StartCrawlers

class crawler_TimeTableSportKlub_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( /*$station['id'] == 15 ||*/ $station['id'] == 35 || $station['id'] == 36 || $station['id'] == 29 || $station['id'] == 37 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 15
	/*public function SportKlub1Action ( $StationId )
	{
		$XmlUrl = 'http://www.sportklubtv.si/programska-sema.php?d=';
		$tableOrder = 1;
		$this->crawlSportKlub ( $StationId, $XmlUrl, $tableOrder );
	}*/
	
	// id = 35
	public function SportKlub2Action ( $StationId )
	{
		$XmlUrl = 'http://www.sportklubtv.si/programska-sema.php?d=';
		$tableOrder = 2;
		$this->crawlSportKlub ( $StationId, $XmlUrl, $tableOrder );
	}		
	
	// id = 36
	public function SportKlub3Action ( $StationId )
	{
		$XmlUrl = 'http://www.sportklubtv.si/programska-sema.php?d=';
		$tableOrder = 3;
		$this->crawlSportKlub ( $StationId, $XmlUrl, $tableOrder );
	}
	
	// id = 29
	public function SportKlubHdAction ( $StationId )
	{
		$XmlUrl = 'http://www.sportklubtv.si/programska-sema.php?d=';
		$tableOrder = 4;
		$this->crawlSportKlub ( $StationId, $XmlUrl, $tableOrder );
	}	

	// id = 37
	public function SportKlubGolfAction ( $StationId )
	{
		$XmlUrl = 'http://www.sportklubtv.si/programska-sema.php?d=';
		$tableOrder = 5;
		$this->crawlSportKlub ( $StationId, $XmlUrl, $tableOrder );
	}	
	
	// CRAWLER SETTINGS
	protected function crawlSportKlub ( $StationId, $XmlUrl, $tableOrder )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$htmlUrl = $XmlUrl;

		$dynXPath = '//div[@class="sk_programska"]['. $tableOrder . ']/table[1]/tr';
		
		$dynData = Array (
			'time' => Array (
				'xpath' => 'td[1]',
				'required' => true
			),
			'title' => Array (
				'xpath' => 'td[2]',
				'required' => false
			),
			'type' => Array (
				'xpath' => 'td[2]/span',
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
					$this->informFailure ( $StationId, 'SportKlub crawler error', $currentDate );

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
						$time = $item['time'];
										
					//title
					if ( IsSet ( $item['title'] ) === true )
						$title = rtrim ( $item['title'] );
						
					// type
					if ( IsSet ( $item['type'] ) === true )
					{
						$type = $item['type'];
						$type = strtolower ( $type );
						$type = Str_Replace ( 'Ž', 'ž', $type );
							
						if ( $title !='' )
							$title = $title . ', ' . $type;												
					}						
						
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
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>