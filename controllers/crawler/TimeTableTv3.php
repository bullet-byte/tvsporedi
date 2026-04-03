<?php

// crwaler controler to get tv schedule for RTVSLO
// by Tine Koloini, july 12, 2016 č
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableTv3/StartCrawlers

class crawler_TimeTableTv3_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 28 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 28
	public function Tv3Action ( $StationId )
	{
		$XmlUrl = 'http://www.tv3m.si/osnovna.php?stran=spored&dan=';
		$this->crawlTv3 ( $StationId, $XmlUrl );
	}	
	
	// CRAWLER SETTINGS
	protected function crawlTv3 ( $StationId, $XmlUrl )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$htmlUrl = $XmlUrl;

		$dynXPath = '//table[@cellpadding="0" and @cellspacing="0" and @border="0" and @width="630px"]/tr';
		
		
		$dynData = Array (
			'time' => Array (
				'xpath' => 'td[1]/span',
				'required' => true
			),
			'title' => Array (
				'xpath' => 'td[2]/span[@class="spored_naslov_izpis"]',
				'required' => true
			),
			'originalTitle' => Array (
				'xpath' => 'td[2]/span[@class="spored_naslov_tuji_izpis"]',
				'required' => false
			),
			'type' => Array (
				'xpath' => 'td[2]/span[@class="spored_tip_izpis"]',
				'required' => false
			),				
			'descriptionPart3b' => Array (
				'xpath' => 'td[2]/span[@class="spored_del_izpis"]',
				'required' => false
			)			
		);

		// we start with tomorrows schedule since today does not have items that were already broadcasted
		$currentDate = Date ( 'Y-m-d' );
		$currentDate = Date ( 'Y-m-d', StrToTime ( $currentDate ) + 60 * 60 * 24 + 1 );
		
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
						$this->informFailure ( $StationId, 'TV3 medias crawler error', $currentDate );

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
						$title = $item['title'];
					
					// original title
					if ( IsSet ( $item['originalTitle'] ) === true )
					{
						// subtitle
						$descriptionPart1 = $item['originalTitle'];	
					}
						
					//description
					if ( IsSet ( $item['descriptionPart3b'] ) === true )
					{
						$descriptionPart3b = $item['descriptionPart3b'];
						$descriptionPart3b = Str_Replace ( '(', '', $descriptionPart3b );
						$descriptionPart3b = Str_Replace ( ')', '', $descriptionPart3b );
						
						if ( $title !='' )
							$title = $title . ', ' . $descriptionPart3b;
							
						if ( $descriptionPart1 !='' )
							$descriptionPart1 = $descriptionPart1 . ', ' . $descriptionPart3b;							
					}
					
					// type
					if ( IsSet ( $item['type'] ) === true )
					{
						$type = $item['type'];	
							
						if ( $descriptionPart1 !='' )
							$descriptionPart1 = $descriptionPart1 . ', ' . $type;												
					}
						
					//make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = true );
				}

				$currentDate = Date ( 'Y-m-d', StrToTime ( $currentDate ) + 60 * 60 * 24 + 1 ); // add 1 day to the current date */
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