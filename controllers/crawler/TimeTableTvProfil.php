<?php

// crwaler controler to get tv schedule for croatian TV stations
// by Tine Koloini, july 13, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableTvProfil/StartCrawlers

class crawler_TimeTableTvProfil_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 25 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 25
	public function NovaTvAction ( $StationId )
	{
		$XmlUrl = 'https://tvprofil.net/xmltv/data/nova.hr/weekly_nova.hr_tvprofil.net.xml';
		$this->crawlTvProfil ( $StationId, $XmlUrl );
	}
	
	// CRAWLER SETTINGS
	protected function crawlTvProfil ( $StationId, $XmlUrl )
	{
		$time = Time ();
		$todayDate = date ( 'Ymd', $time );
		
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		
		$xml = @SimpleXml_Load_File ( $XmlUrl, 'SimpleXMLElement', LIBXML_NOCDATA );

		// no data?
		if ( $xml === false || !IsSet ( $xml->programme ) )
		{
			$this->informFailure ( $StationId, 'TV Profil: can\'t load xml: '. $XmlUrl, $todayDate );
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
			if ( $item->category != '' )
				$descriptionPart1 = $title . ', ' . $item->category;

			// description
			if ( $item->desc != '')
			{
				$descriptionPart5 = $item->desc;
				$descriptionPart5 = str_replace ( "(više na http://tvprofil.net)", "", $descriptionPart5 );
			}
			
			//make it all together
			$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbLink, $isThisMovie = false, $PartialOnly = true );
		} 
	}

	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>