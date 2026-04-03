<?php

// crwaler controler to get tv schedule for Sport TV
// by Jan Hančič, updated by Tine Koloini, july 7, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableSportTv/StartCrawlers

class crawler_TimeTableSportTv_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 7 || $station['id'] == 8 || $station['id'] == 34 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 7
	public function SportTv1Action ( $StationId )
	{
		$this->crawlSportTv ( $StationId, 1 );
	}
	
	// id = 8
	public function SportTv2Action ( $StationId )
	{
		$this->crawlSportTv ( $StationId, 2 );
	}		
	
	// id = 34
	public function SportTv3Action ( $StationId )
	{
		$this->crawlSportTv ( $StationId, 3 );
	}
	
	// CRAWLER SETTINGS
	protected function crawlSportTv ( $StationId, $Num )
	{
		$time = Time ();
		$currentDate = Date ( 'Y-m-d', $time );
		
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$url = 'https://gaja.sport-tv.si/extPhp/modExportXmlSportTVSiol.php?x=1';

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // disabled SSL check, NOT recommended though
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
		
		$xml = curl_exec($ch);		
		curl_close($ch);
	
		$xml = Str_Replace ( '&', '&amp;', $xml );
		$xml = @SimpleXml_Load_String ( $xml, 'SimpleXMLElement' );

		if ( $xml === false )
		{
			$this->informFailure ( $StationId, 'Šport TV: can\'t load xml', $currentDate );
			return;
		}

		// update table with last update info
		$scheduleModel->LastUpdateTimeTable ( $StationId );		
		
		$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbLink = '';
		
		$currentDate = null;
		
		foreach ( $xml->oddaja as $key => $item )
		{
			if ( $item->num == $Num )
			{
				$date = Explode ( ' ', $item->date ); // $item->date has this format: YYYY-MM-DD HH:MM:SS
				$time = Explode ( ':', $date[1] );
				$time = $time[0] . ':' . $time[1];
				$date = $date[0];

				if ( $currentDate == null || $currentDate != $date )
				{
					$currentDate = $date;

					if ( StrToTime ( $currentDate ) >= StrToTime ( Date ( 'Y-m-d' ) ) )
						$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
				}

				// title
				if ( $item->title1 != '' )
					$title = (string)$item->title1 . ': ' . (string)$item->title2;
				else 
					$title = (string)$item->title2;
					
				if ( $item->tip != '' )
					$title = $title . ', ' . $item->tip;
					
				$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = false );
				
			}
		}
	}

	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>