<?php

class crawler_TimeTable_Controller extends Cli_Controller
{

	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 6 || $station['id'] == 9 || $station['id'] == 10 || $station['id'] == 11 || $station['id'] == 14 || $station['id'] == 16 || $station['id'] == 17 || $station['id'] == 18 || $station['id'] == 20 || $station['id'] == 21 || $station['id'] == 25 || $station['id'] == 26 || $station['id'] == 27 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
				Sleep ( 1 );
			}
		}
	}
	
	/* TVSPOREDI.si STATIONS LIST */
	
	public function DiscoveryChannelAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Discovery');
	}
	
	public function NationalGeographicAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'NGC');
	}	
	
	public function TravelChannelAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Travel');
	}	

	public function AnimalPlanetAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Animal+Planet');
	}	
	
	public function FoxAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'FOX');
	}	
	
	public function FoxLifeAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Fox+Life');
	}
	
	public function FoxCrimeAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Fox+Crime');
	}

	public function TlcAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'TLC+Balkan');
	}
	
	public function Tv1000Action ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'TV+1000');
	}	
	public function UniversalChannelAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Universal+Channel');
	}
	
	public function HboAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'HBO');
	}		
	
	public function CartoonNetTntAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Cartoon');
	}

	public function EurosportAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'Eurosport+1');
	}
	
	public function NovaTvAction ( $StationId )
	{
		$this->crawlTvSporediSi ( $StationId, 'NOVA+TV');
	}
	
	/* TVSPOREDI.si CRAWLER  SETUP */
	protected function crawlTvSporediSi ( $StationId, $ChannelId )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );

		$days = Array (
			'a' => Date ( 'Y-m-d' ),
			'b' => Date ( 'Y-m-d', Time () + 60 * 60 * 24 + 1 ),
			'c' => Date ( 'Y-m-d', Time () + 60 * 60 * 24 * 2 + 1 )
		);

		foreach ( $days as $dayKey => $dayDate )
		{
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
				$dyn = new DynFetcher ( 'http://www.tvsporedi.si/spored.php?id=' . $ChannelId );
				// $ChannelId;
				$items = $dyn->find ( $dynXPath, $dynData );
				$itemsCount = Count ( $items );

				if ( $itemsCount == 0 )
				{
					//$this->informFailure ( $StationId, 'no items', $dayDate );
					return;
				}

				// dump exsisting data for this day
				$scheduleModel->DeleteDayTimeTable ( $StationId, $dayDate );

				foreach ( $items as $key => $item )
				{
					$title = '';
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
					
					$scheduleModel->InsertTimeTableItem ( $StationId, $dayDate, $item['time'], 0, $title, $description, '', $PartialOnly = true );
					Sleep ( 1 ); // we wait a second before crawling another item
				}
			}
			catch ( Exception $e )
			{

				$this->informFailure ( $StationId, $e->getMessage (), $dayDate );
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