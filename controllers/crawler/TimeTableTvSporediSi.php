<?php

class crawler_TimeTableTvSporediSi_Controller extends Cli_Controller
{

	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 10 || $station['id'] == 14 || $station['id'] == 15 || $station['id'] == 16 || $station['id'] == 17 || $station['id'] == 21 || $station['id'] == 22 || $station['id'] == 27 || $station['id'] == 28 || $station['id'] == 30 || $station['id'] == 35 || $station['id'] == 36 || $station['id'] == 41 || $station['id'] == 42 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}
	
	/* TVSPOREDI.si STATIONS LIST */
	
	public function SportKlub1Action ( $StationId ) // id = 15
	{
		$this->crawlTvSporediSi ( $StationId, 'SportKlub+1+HD');
	}
	
	public function SportKlub2Action ( $StationId ) // id = 35
	{
		$this->crawlTvSporediSi ( $StationId, 'SportKlub+2+HD');
	}

	public function SportKlub3Action ( $StationId ) // id = 36
	{
		$this->crawlTvSporediSi ( $StationId, 'SportKlub+3+HD');
	}
	
	public function DivaAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'DIVA+HD');
	}
	
	public function DiscoveryChannelAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Discovery+HD');
	}
	
	public function TravelChannelAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Travel+HD');
	}	

	public function AnimalPlanetAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Animal+Planet+HD');
	}
	
	public function TlcAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'TLC+Balkan+HD');
	}
	
	public function CartoonNetTntAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Cartoon+HD');
	}
	
	public function CinestarAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Cinestar+1+HD');
	}	
	
	public function NetTvAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Net+TV+HD');
	}		
	
	public function PlanetTvAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Planet+TV+HD');
	}
	
	public function Tv3Action ( $StationId ) // id = 28
	{
		$this->crawlTvSporediSi ( $StationId, 'TV3+Medias+HD');
	}
	
	public function EurosportAction ( $StationId ) // id = 22
	{
		$this->crawlTvSporediSi ( $StationId, 'Eurosport+1HD');
	}

	public function CrawlSingleDebug ( $StationId, $ChannelId )
	{
		return $this->crawlTvSporediSi ( $StationId, $ChannelId, true );
	}		
	
	/* TVSPOREDI.si CRAWLER  SETUP */
	protected function crawlTvSporediSi ( $StationId, $ChannelId, $Debug = false )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );

		$debugData = Array (
			'station_id' => $StationId,
			'channel_id' => $ChannelId,
			'total_items' => 0,
			'total_inserted' => 0,
			'days' => Array (),
			'errors' => Array ()
		);

		$days = Array (
			'a' => Date ( 'Y-m-d' ),
			'b' => Date ( 'Y-m-d', Time () + 60 * 60 * 24 + 1 ),
			'c' => Date ( 'Y-m-d', Time () + 60 * 60 * 24 * 2 + 1 )
		);

		foreach ( $days as $dayKey => $dayDate )
		{
			$dayInfo = Array (
				'day_key' => $dayKey,
				'date' => $dayDate,
				'url' => 'https://www.tvsporedi.si/spored.php?id=' . $ChannelId,
				'status' => 'started',
				'items_count' => 0,
				'inserted_count' => 0,
				'error' => ''
			);

			$dynXPath = '//div[@id="' . $dayKey . '"]//div[@class="schedule"]//div';
			$dynData = Array (
				'time' => Array (
					'xpath' => 'div[@class="time"]',
					'required' => true
				),
				'title_no_link' => Array (
					'xpath' => 'div[@class="prog"]',
					'required' => false
				),
				'title_link' => Array (
					'xpath' => 'div[@class="prog"]/a',
					'required' => false
				),
				'description' => Array (
					'xpath' => 'div[contains(@class,"desc")]',
					'required' => false
				)
			);

			try
			{
				$dyn = new DynFetcher ( 'https://www.tvsporedi.si/spored.php?id=' . $ChannelId );
				// $ChannelId;
				$items = $dyn->find ( $dynXPath, $dynData );
				$itemsCount = Count ( $items );
				$dayInfo['items_count'] = $itemsCount;

				if ( $itemsCount == 0 )
				{
					//$this->informFailure ( $StationId, 'no items', $dayDate );
					$dayInfo['status'] = 'empty';
					if ( $Debug === true )
						$debugData['days'][] = $dayInfo;
					continue;
				}
				
				// dump exsisting data for this day
				$scheduleModel->DeleteDayTimeTable ( $StationId, $dayDate );

				// update table with last update info
				$scheduleModel->LastUpdateTimeTable ( $StationId );				
				
				$insertedCount = 0;

				foreach ( $items as $key => $item )
				{
					$time = $title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbLink = '';
				
					// time
					$time = $item['time'];
					
					// date
					$currentDate = $dayDate;
					
					// title
					if ( $item['title_no_link'] != '' )
						$title = $item['title_no_link'];
					else
						$title = $item['title_link'];

					$title = Str_Replace ( '-', ' - ', $title );
					$title = Str_Replace ( ':', ' -', $title );
					$title = Str_Replace ( 'show', 'Show', $title );
					$title = Str_Replace ( 'Pon.', 'ponovitev', $title );
					$title = Str_Replace ( 'pon.', 'ponovitev', $title );
					$title = Str_Replace ( ' S ', 's', $title );
					$title = Str_Replace ( '24UR, 2014', '24UR', $title );
					$title = Str_Replace ( '24UR vreme, 2014', '24UR vreme', $title );
					$title = Str_Replace ( '24UR zvečer, 2014', '24UR zvečer', $title );
					$title = Str_Replace ( '24UR zvečer, 2014', '24UR zvečer', $title );
					$title = Str_Replace ( '24UR popoldne, 2014', '24UR popoldne', $title );
					$title = Str_Replace ( 'Eurojackpot, 2014', 'Eurojackpot', $title );
					$title = Str_Replace ( 'Svet, 2014', 'Svet', $title );
					$title = Str_Replace ( 'Svet, 2013', 'Svet', $title );					
					$title = Str_Replace ( 'Svet, 2013', 'Svet', $title );
					
					// description
					$description = '';
					if ( IsSet ( $item['description'] ) === true )
						$description = $item['description'];

					$description = Str_Replace ( '24UR vreme; SLO;... ', '', $description );
					$description = Str_Replace ( '24UR; SLO;... ', '', $description );
					$description = Str_Replace ( '24UR zvečer; SLO;... ', '', $description );						
					$description = Str_Replace ( '24UR popoldne; SLO;... ', '', $description );	
					$description = Str_Replace ( 'Eurojackpot; SLO;... ', '', $description );
					$description = Str_Replace ( 'sezona 1;', 'prva sezona / ', $description );
					$description = Str_Replace ( 'sezona 2;', 'druga sezona / ', $description );
					$description = Str_Replace ( 'sezona 3;', 'tretja sezona / ', $description );
					$description = Str_Replace ( 'sezona 4;', 'četrta sezona / ', $description );
					$description = Str_Replace ( 'sezona 5;', 'peta sezona / ', $description );					
					$description = Str_Replace ( 'sezona 6;', 'šesta sezona / ', $description );					
					$description = Str_Replace ( 'sezona 7;', 'sedma sezona / ', $description );					
					$description = Str_Replace ( 'sezona 8;', 'osma sezona / ', $description );					
					$description = Str_Replace ( 'sezona 9;', 'deveta sezona / ', $description );					
					$description = Str_Replace ( 'sezona 10;', 'deseta sezona / ', $description );					
					$description = Str_Replace ( 'sezona 11;', 'enajsta sezona / ', $description );					
					$description = Str_Replace ( 'sezona 12;', 'dvanajsta sezona / ', $description );					
					$description = Str_Replace ( 'sezona 13;', 'trinajsta sezona / ', $description );					
					$description = Str_Replace ( 'sezona 14;', 'štirinajsta sezona / ', $description );					
					$description = Str_Replace ( 'sezona 15;', 'petnajsta sezona / ', $description );					
					$description = Str_Replace ( ';...', '<br />', $description );
					$description = Str_Replace ( ';', ' - ', $description );
					$description = Str_Replace ( 'I:', '<i>Igrajo:</i>', $description );
					$description = Str_Replace ( '...', '.<br />', $description );
					$description = Str_Replace ( 'R:', '<i>Režija:</i>', $description );
					$description = Str_Replace ( '- SLO -', '-', $description );
					$description = Str_Replace ( '- SLO', '', $description );
					$description = Str_Replace ( 'SLO', 'Slo', $description );
					$description = Str_Replace ( 'ZDA', 'Zda', $description );
					$description = Str_Replace ( 'PoročilaV', 'V', $description );
					$description = Str_Replace ( 'DnevnikZ', 'Z', $description );
					$description = Str_Replace ( 'KulturaKultura', 'Kultura', $description );
					$description = Str_Replace ( '-%20-', '', $description );	 
					$description = Str_Replace ( 'Leto produkcije:', '', $description );	 
					$description = Str_Replace ( 'Država: ', '', $description );
					$description = Str_Replace ( 'Žanr: ', '', $description );
					$description = Str_Replace ( ' eur', '€', $description );
					$description = Str_Replace ( '-  epizoda 0 -  ', '-', $description );
										
					$descriptionPart5 = $description;
					
					//make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = true );
					$insertedCount++;
					
					usleep (100000); // 0.1 second			
				}

				$dayInfo['status'] = 'ok';
				$dayInfo['inserted_count'] = $insertedCount;
				if ( $Debug === true )
				{
					$debugData['days'][] = $dayInfo;
					$debugData['total_items'] = $debugData['total_items'] + $itemsCount;
					$debugData['total_inserted'] = $debugData['total_inserted'] + $insertedCount;
				}
			}
			catch ( Exception $e )
			{
				if ( $Debug === true )
				{
					$dayInfo['status'] = 'error';
					$dayInfo['error'] = $e->getMessage ();
					$debugData['days'][] = $dayInfo;
					$debugData['errors'][] = $dayDate . ' - ' . $e->getMessage ();
					continue;
				}

				$this->informFailure ( $StationId, $e->getMessage (), $dayDate );
				return;
			}
		}

		if ( $Debug === true )
			return $debugData;
	}	
	
	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>
