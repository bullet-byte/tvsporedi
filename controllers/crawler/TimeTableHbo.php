<?php

// crwaler controler to get tv schedule for proplus tv stations
// by Tine Koloini, july 4, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableProPlus/StartCrawlers

class crawler_TimeTableHbo_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 9 || $station['id'] == 43 || $station['id'] == 44 || $station['id'] == 45 || $station['id'] == 46 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
				sleep (1);
			}
		}
	}

	// STATIONS SETTINGS
	// id = 9
	public function HboAction ( $StationId )
	{
		$XmlUrl = 'HBO';
		$this->crawlHbo ( $StationId, $XmlUrl );
	}

	// id = 43
	public function Hbo2Action ( $StationId )
	{
		$XmlUrl = 'HBO2';
		$this->crawlHbo ( $StationId, $XmlUrl );
	}
	
	// id = 44
	public function Hbo3Action ( $StationId )
	{
		$XmlUrl = 'HBO3';
		$this->crawlHbo ( $StationId, $XmlUrl );
	}	
	
	// id = 45
	public function CinemaxAction ( $StationId )
	{
		$XmlUrl = 'CMAX';
		$this->crawlHbo ( $StationId, $XmlUrl );
	}	

	// id = 46
	public function Cinemax2Action ( $StationId )
	{
		$XmlUrl = 'CMAX2';
		$this->crawlHbo ( $StationId, $XmlUrl );
	}		
	
	// CRAWLER SETTINGS
	protected function crawlHbo ( $StationId, $XmlUrl )
	{
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );

		// start with today's date and continue to pull data for each next day untill there is data
		$time = Time ();
		$daysCrawled = 0;		
		$currentDate = Date ( 'Y-m-d', $time );
		
		while ( true )
		{	
			$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbData = '';
			$ftpfileName = 'https://www.hbo.si/schedule/xml?date=' . $currentDate . '&channel=' . $XmlUrl . '&structure=2';
		
			$xml = @SimpleXml_Load_File ( $ftpfileName, 'SimpleXMLElement', LIBXML_NOCDATA );
			
			// no data?
			if ( $xml === false || !IsSet ( $xml->vwScheduledTitle ) )
			{
				$this->informFailure ( $StationId, 'HBO: can\'t load xml: '. $XmlUrl, $currentDate );
				return;
			}
			
			// dump exsisting data for this day
			if ( StrToTime ( $currentDate ) >= StrToTime ( Date ( 'Y-m-d' ) ) )
				$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
				
			// update table with last update info
			$scheduleModel->LastUpdateTimeTable ( $StationId );				
			
			foreach ( $xml->vwScheduledTitle as $item )
			{
				$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbData = '';
				
				// get date & time
				$date = substr( $item->ScheduleDay, 0, -23);
				$time = SubStr ( $item->StartTime, 11, 2 ) . SubStr ( $item->StartTime, 13, 3 );
		
				if ( StrToTime ( $currentDate ) >= StrToTime ( $date ) ) // schedule for today has items for another day too
				{
					$isThisMovie = false;
					
					$year = 1900;
					
					// title
					if ( $item->LocalTitle != '' )
					{
						$title = $item->LocalTitle;
						$title = trim ( $title );	
					}
					
					// original title
					if ( $item->OriginalTitle != '' )
						$descriptionPart1 = ucwords ( strtolower ( $item->OriginalTitle ) );

					// year
					if ( $item->ProductionDate != '' )
					{
						$descriptionPart2 = $item->ProductionDate;
						$year = $item->ProductionDate;
					}
				
					// season
					if ( $item->Season != 0 )
					{
						$descriptionPart3a = $item->Season;
						$descriptionPart3b = $item->EpisodeNumber;
					}
					
					// duration
					if ( $item->Runtime != 0 )
						$durationsec = $item->Duration;
						
					if ( $item->OriginalTitle != '' && $item->ProductionDate != '' && $item->ContentType == 'movies' )
					{
						// go to imdb and get movie data
						$imdbData = null;
						$imdbData = $this->GetImdbInfoFromTitle ( $descriptionPart1, $year );
			
						// genre add to title
						if ( IsSet ( $imdbData[0]['Genre'] ) && $imdbData[0]['Genre'] != '' ) 
						{
							// we just take the first one
							$firstGenre = explode (', ', $imdbData[0]['Genre'] );
							$firstGenre = ( new spored )->GetImdbGenre ( $firstGenre[0] );
							$descriptionPart2 = $descriptionPart2 . ', <i>' . $firstGenre . '</i>';
						}					
					}
					
					// short description
					if ( $item->LocalLogLine != '')
						$descriptionPart5 =	'<span class="Intro">'. $item->LocalLogLine . '</span>';
						
					// long description
					if ( $item->LocalSynopsis != '')
					{
						if ( $descriptionPart5 != '' )
							$descriptionPart5 =	$descriptionPart5 . $item->LocalSynopsis;
						else
							$descriptionPart5 = $item->LocalSynopsis;			
					}				
					
					// cast
					if ( $item->LocalCast != '')
						$descriptionPart6 = $item->LocalCast;			
				
					// directors
					if ( $item->LocalDirector != '')
						$descriptionPart7 = $item->LocalDirector;
					
					// do we have a movie?
					if ( $item->ContentType == 'movies' )
					{
						// add "movie" to the title
						$title = $this->AddMovieToTitle ( $title );
					
						// submit movie to our movie database
						if ( IsSet ( $imdbData ) && $imdbData != null ) 
							$isThisMovie = true;
					}				
					
					// make it all together
					$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbData, $isThisMovie, $PartialOnly = true );
				}
			}
			
			$daysCrawled++;
			
			if ( $daysCrawled >= 7 )
				break;
			
			$currentDate = Date ( 'Y-m-d', StrToTime ( $currentDate ) + 60 * 60 * 24 + 1 ); // add 1 day to the current date
		}
	}
	
	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>