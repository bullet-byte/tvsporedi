<?php

// crwaler controler to get tv schedule for croatian TV stations
// by Tine Koloini, july 6, 2016 č
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableHrt/StartCrawlers

class crawler_TimeTableHrt_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 23 || $station['id'] == 24 || $station['id'] == 33 || $station['id'] == 38 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 23
	public function Htv1Action ( $StationId )
	{
		$XmlUrl = 'https://arhiv-raspored.hrt.hr/format/xmltv.xml?mreza=2';
		$this->crawlHrt ( $StationId, $XmlUrl );
	}
	
	// id = 24
	public function Htv2Action ( $StationId )
	{
		$XmlUrl = 'https://arhiv-raspored.hrt.hr/format/xmltv.xml?mreza=3';
		$this->crawlHrt ( $StationId, $XmlUrl );
	}		
	
	// id = 33
	public function Htv3Action ( $StationId )
	{
		$XmlUrl = 'https://arhiv-raspored.hrt.hr/format/xmltv.xml?mreza=4';
		$this->crawlHrt ( $StationId, $XmlUrl );
	}	
	
	// id = 38
	public function Htv4Action ( $StationId )
	{
		$XmlUrl = 'https://arhiv-raspored.hrt.hr/format/xmltv.xml?mreza=40';
		$this->crawlHrt ( $StationId, $XmlUrl );
	}	
	
	// CRAWLER SETTINGS
	protected function crawlHrt ( $StationId, $XmlUrl )
	{
		$time = Time ();
		$todayDate = date ( 'Ymd', $time );
		
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		
		$xml = @SimpleXml_Load_File ( $XmlUrl, 'SimpleXMLElement', LIBXML_NOCDATA );

		// no data?
		if ( $xml === false || !IsSet ( $xml->programme ) )
		{
			$this->informFailure ( $StationId, 'HRT: can\'t load xml: '. $XmlUrl, $todayDate );
			return;
		}
		
		// fetch data from xml
		$currentDate = null;
		
		foreach ( $xml->programme as $key => $item )
		{
			// get date & time
			$date = SubStr ( $item['start'], 0, 4 ) . '-' . SubStr ( $item['start'], 4, 2 ) . '-' . SubStr ( $item['start'], 6, 2 );
			$time = SubStr ( $item['start'], 8, 2 ) . ':' . SubStr ( $item['start'], 10, 2 );

			// dump existing data
			if ( $currentDate === null || StrToTime ( $date ) > StrToTime ( $currentDate ) )
			{
				$currentDate = $date;
				$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
			}
			
			// update table with last update info
			$scheduleModel->LastUpdateTimeTable ( $StationId );			

			$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbLink = '';
			
			//title
			if ( $item->title != '')
				$title = $item->title;	

			// original title
			if ( $item->{'sub-title'} != '' )
				$descriptionPart1 = ucfirst ( strtolower ( $item->{'sub-title'} ) ); // they have cpas lock items
			
			// year
			if ( $item->date != '')
				$descriptionPart2 = str_replace ( '.', '', $item->date );
				
			// description
			if ( $item->desc != '')
				$descriptionPart5 = $item->desc;
			
			// cast
			if ( $item->credits->actor != '')
				$descriptionPart6 = $item->credits->actor;			
		
			// directors
			if ( $item->credits->actor != '' && $item->credits->director != '')
				$descriptionPart7 = $item->credits->director;
				
			//make it all together
			$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = false );
		}
	}

	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>