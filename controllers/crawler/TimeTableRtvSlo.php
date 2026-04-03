<?php

// crwaler controler to get tv schedule for RTVSLO
// by Tine Koloini, july 7, 2016 č
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableRtvSlo/StartCrawlers

class crawler_TimeTableRtvSlo_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 2 || $station['id'] == 3 || $station['id'] == 4 || $station['id'] == 12 || $station['id'] == 13 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 2
	public function TvSlo1Action ( $StationId )
	{
		$XmlUrl = 'https://api.rtvslo.si/spored/getProvys/TVS1/';
		$this->crawlRtvSlo ( $StationId, $XmlUrl );
	}	
	
	// id = 3
	public function TvSlo2Action ( $StationId )
	{
		$XmlUrl = 'https://api.rtvslo.si/spored/getProvys/TVS2/';
		$this->crawlRtvSlo ( $StationId, $XmlUrl );
	}	
	
	// id = 4
	public function TvSlo3Action ( $StationId )
	{
		$XmlUrl = 'https://api.rtvslo.si/spored/getProvys/TVS3/';
		$this->crawlRtvSlo ( $StationId, $XmlUrl );
	}
	
	// id = 12
	public function TvKoperAction ( $StationId )
	{
		$XmlUrl = 'https://api.rtvslo.si/spored/getProvys/TVKP/';
		$this->crawlRtvSlo ( $StationId, $XmlUrl );
	}	
	
	// id = 13
	public function TvMariborAction ( $StationId )
	{
		$XmlUrl = 'https://api.rtvslo.si/spored/getProvys/TVMB/';
		$this->crawlRtvSlo ( $StationId, $XmlUrl );
	}		
	
	// CRAWLER SETTINGS
	protected function crawlRtvSlo ( $StationId, $XmlUrl )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );

		// start with today's date and continue to pull data for each next day untill there is data
		$time = Time ();
		$daysCrawled = 0;		
		$currentDate = Date ( 'Y-m-d', $time );
		
		while ( true )
		{
			$xml = @SimpleXml_Load_File ( $XmlUrl . $currentDate, 'SimpleXMLElement', LIBXML_NOCDATA );
			
			if ( $xml === false )
			{
				$this->informFailure ( $StationId, 'can\'t load xml', $currentDate );
				return;
			}

			// they use DOM files
			// http://www.way2tutorial.com/xml/generate_xml_file_in_php_and_perform_read_write_manipulate_operation.php			
			if ( !IsSet ( $xml->TXSCHED->PROGRAMMES->PROGRAMME ) )
				break; // no more data
			
			// dump exsisting data for this day
			if ( StrToTime ( $currentDate ) >= StrToTime ( Date ( 'Y-m-d' ) ) )
				$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
				
			// update table with last update info
			$scheduleModel->LastUpdateTimeTable ( $StationId );				
			
			foreach ( $xml->TXSCHED->PROGRAMMES->PROGRAMME as $item )
			{
				$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbData = '';
				
				//time
				$scheduleItemTime = (string)$item['BILLEDSTART'];
				$scheduleItemTime = substr($scheduleItemTime, 0, 5); // Extract "HH:MM" from "HH:MM:SS"

				//title
					// one title
					if ( $item->TITLES->TITLE->SLO != '' ) // main title
						$title = $item->TITLES->TITLE->SLO;

					if ( $title === '' && $item->TITLES->EPTITLE->SLO != '' ) // main title missing, check other title
						$title = $item->TITLES->EPTITLE->SLO;
						
					if ( $title === '' && $item->TITLES->SLOTTITLE != '' ) // second title missing, check other title
						$title = $item->TITLES->SLOTTITLE;
					
					// combined title
					if ( $item->TITLES->TITLE->SLO != '' && $item->TITLES->EPTITLE->SLO != '' )
						$title = $item->TITLES->TITLE->SLO . ': ' . $item->TITLES->EPTITLE->SLO;
						
					 // add season 
					 // season can be "2015" -> we add it to the title
						if ( $title != '' && $item->TITLES->EPISODENR != '' && $item->TITLES->EPISODES && $item->TITLES->SEASON != '' && $item->TITLES->SEASON >= 1900 )
						{
							$title = $title . ' (' . $item->TITLES->EPISODENR . '/' . $item->TITLES->EPISODES . ', ' . $item->TITLES->SEASON . ')';
							$descriptionPart2 = $item->TITLES->SEASON;
						}
							
						else if ( $title != '' && $item->TITLES->EPISODENR && $item->TITLES->SEASON != ''  && $item->TITLES->SEASON >= 1900 )
						{
							$title = $title . ' (' . $item->TITLES->EPISODENR . ', ' . $item->TITLES->SEASON . ')';
							$descriptionPart2 = $item->TITLES->SEASON;
						}
						
					 // season can be "2"
						else if ( $title != '' && $item->TITLES->EPISODENR != '' && $item->TITLES->EPISODES && $item->TITLES->SEASON != '' )
						{
							//-> we add it to the title
							$title = $title . ' (' . $item->TITLES->EPISODENR . '/' . $item->TITLES->EPISODES . ')';

							// -> we add it to description
							if ( $item->{'TITLES'}->{'ORIG_SERIESTITLE'} != '' )
							{
								$descriptionPart1 = $item->{'TITLES'}->{'ORIG_SERIESTITLE'};
								$descriptionPart1 = ucfirst ( strtolower ( $descriptionPart1 ) );
							}
							
							// -> we add it to description							
							$descriptionPart3a = $item->TITLES->SEASON;
							$descriptionPart3b = $item->TITLES->EPISODENR;
						}
							
						else if ( $title != '' && $item->TITLES->EPISODENR != '' && $item->TITLES->SEASON != '' )
						{
							//-> we add it to the title
							$title = $title . ' (' . $item->TITLES->EPISODENR . '. del' . ')';

							// -> we add it to description
							if ( $item->{'TITLES'}->{'ORIG_SERIESTITLE'} != '' )
							{
								$descriptionPart1 = $item->{'TITLES'}->{'ORIG_SERIESTITLE'};
								$descriptionPart1 = ucfirst ( strtolower ( $descriptionPart1 ) );
							}
							
							// -> we add it to description							
							$descriptionPart3a = $item->TITLES->SEASON;
							$descriptionPart3b = $item->TITLES->EPISODENR;
						}
				
					// add also subtitle to everything if we have some title already
					$movietitle = $title;
					
					if ( $title != '' && $item->TITLES->SUBTITLE->SLO != '' )
					{
						$title = $title . ' - ' . $item->TITLES->SUBTITLE->SLO;
					}

					//ponovitev?
					if ( $title != '' && $item->PREMIERE != '' )
					{
						$replay = $item->PREMIERE;
						$replay = Str_Replace ( 'Avtomatska ', '', $replay );
						$title = $title . ', ' . strtolower ( $replay );
					}
			
				// duration
				if ( $item->PROG_DURATION != '' )
					$durationsec = $item->PROG_DURATION;
					sscanf ($durationsec, "%d:%d:%d", $hours, $minutes, $seconds);
					$durationsec = isset($seconds) ? $hours * 3600 + $minutes * 60 + $seconds : $hours * 60 + $minutes;
					
				// description
				if ( isset ( $item->{'SYNOPSIS_ALL'}->{'TXREQ_SYNOPSIS'}->{'SYNOPSIS_OPIS'}->{'SLO'} ) && $item->{'SYNOPSIS_ALL'}->{'TXREQ_SYNOPSIS'}->{'SYNOPSIS_OPIS'}->{'SLO'} != '' )
					$descriptionPart5 = $item->{'SYNOPSIS_ALL'}->{'TXREQ_SYNOPSIS'}->{'SYNOPSIS_OPIS'}->{'SLO'};
					
				// is this a movie?
				$isThisMovie1 = false;
				$isThisMovie2 = false;
				$isThisMovie = false;
				
				if ( $item->TITLES->SLOTTITLE != '' )
					$isThisMovie1 = $this->IsThisMovie ( $item->TITLES->SLOTTITLE );
					
				if ( $item->TITLES->SUBTITLE->SLO != '' )
					$isThisMovie2 = $this->IsThisMovie ( $item->TITLES->SUBTITLE->SLO );					

				if ( $isThisMovie1 == true || $isThisMovie2 == true )
					$isThisMovie = true;
				
				if ( $isThisMovie == true )
				{
					// get year from string
					$Year = '';
					$Year = $item->TECHNOLOGY->PRODYEAR;
					
					if ( $Year != '' && $item->TITLES->ORIGTITLE->ENG != '' )
					{
						// sometime we have two original titles // LIFE FEELS GOOD / CHCE SIE ZYC
						if ( strpos ( $item->TITLES->ORIGTITLE->ENG, '/' ) !== false )
						{
							$importantTitle = explode (' / ', $item->TITLES->ORIGTITLE->ENG );
							$importantTitle = $importantTitle[0];
						}
						else
						{
							$importantTitle = $item->TITLES->ORIGTITLE->ENG;
						}

						// go to imdb and get movie data
						$imdbData = null;
						$imdbData = $this->GetImdbInfoFromTitle ( $importantTitle, $Year );
							
						if ( $imdbData != '' )
						{
							$descriptionPart1 = $imdbData[0]['Title'];
							$descriptionPart2 = $Year;
							
							// genre add to title
							if ( IsSet ( $imdbData[0]['Genre'] ) && $imdbData[0]['Genre'] != '') 
							{
								// we just take the first one
								$firstGenre = explode (', ', $imdbData[0]['Genre'] );
								$firstGenre = ( new spored )->GetImdbGenre ( $firstGenre[0] );
								$descriptionPart2 = $descriptionPart2 . ', <i>' . $firstGenre . '</i>';
							}							
						}
						else
						{
							$isThisMovie = false;
						}
						
						// take movie name out of description
						if ( $descriptionPart5 != '' )
							$descriptionPart5 = str_Replace ( $item->TITLES->ORIGTITLE->ENG, '', $descriptionPart5 ); 
					}
					else
					{
						$isThisMovie = false;
						$imdbData = '';
					}
					
					$title = $movietitle;
					
					// add "movie" to the title
					$title = $this->AddMovieToTitle ( $title );
					
				}					
					
				// make it all together
				$this->SetTvItem ( $StationId, $currentDate, $scheduleItemTime, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbData, $isThisMovie, $PartialOnly = true );
			}
			
			$currentDate = Date ( 'Y-m-d', StrToTime ( $currentDate ) + 60 * 60 * 24 + 1 ); // add 1 day to the current date
						
			$daysCrawled++;
			if ( $daysCrawled >= 7 )
				break;			
		}
	}

	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>