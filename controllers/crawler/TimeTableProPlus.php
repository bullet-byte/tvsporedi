<?php

// crwaler controler to get tv schedule for proplus tv stations
// by Tine Koloini, july 4, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableProPlus/StartCrawlers

class crawler_TimeTableProPlus_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();

		foreach ( $stations as $key => $station )
		{
			if ( $station['id'] == 1 || $station['id'] == 5 || $station['id'] == 19 || $station['id'] == 31 || $station['id'] == 32 || $station['id'] == 100 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$this->$crawlAction ( $station['id'] );
			}
		}
	}

	// STATIONS SETTINGS
	// id = 1
	public function PopTvAction ( $StationId )
	{
		$XmlUrl = 'poptv';
		$this->crawlProPlus ( $StationId, $XmlUrl );
	}
	
	// id = 5
	public function KanalAAction ( $StationId )
	{
		$XmlUrl = 'kanala';
		$this->crawlProPlus ( $StationId, $XmlUrl );
	}	
	
	// id = 19
	public function BrioAction ( $StationId )
	{
		$XmlUrl = 'brio';
		$this->crawlProPlus ( $StationId, $XmlUrl );
	}		
	
	// id = 31
	public function OTOAction ( $StationId )
	{
		$XmlUrl = 'oto';
		$this->crawlProPlus ( $StationId, $XmlUrl );
	}
	
	// id = 32
	public function KINOAction ( $StationId )
	{
		$XmlUrl = 'kino';
		$this->crawlProPlus ( $StationId, $XmlUrl );
	}
	
	// id = 100
	public function AstraAction ( $StationId )
	{
		$XmlUrl = 'astra';
		$this->crawlProPlus ( $StationId, $XmlUrl );
	}
	
	// CRAWLER SETTINGS
	protected function crawlProPlus ( $StationId, $XmlUrl )
	{
		$time = Time ();
		$todayDate = date ( 'Ymd', $time );
		
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );

		$xmlfileName = 'https://www.24ur.com/feed/televizija/tv-spored/' . $XmlUrl . '/xmltv';				
		$xmlfileName = rawurlencode ( utf8_encode ( $xmlfileName ) );
		$xml = SimpleXml_Load_File ( $xmlfileName );

		// no data?
		if ( $xml === false || !IsSet ( $xml->programme ) )
		{
			$this->informFailure ( $StationId, 'Can\'t load xml: '. $xmlfileName, $todayDate );
			return;
		}
		
		// fetch data from xml
		$currentDate = null;
		
		$i = 0;
		foreach ( $xml->programme as $key => $item )
		{
			$i++;

			// get date & time
			$date = date('Y-m-d', strtotime((string) $item['start']));
			$time = date('H.i', strtotime((string) $item['start']));

			// dump existing data
			if ( $currentDate === null || StrToTime ( $date ) > StrToTime ( $currentDate ) )
			{
				$currentDate = $date;
				$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
			}

			// update table with last update info
			$scheduleModel->LastUpdateTimeTable ( $StationId );
					
			$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbData = '';
			
			$isThisMovie = false;
			$maybeMovie = false;

			if ( !empty($item->actors) && empty($item->episode_number) ) {
				$maybeMovie = true;
			}
			
			$year = 1900;
			
			// title
			if ( !empty( $item->title ) )
			{
				$title = trim ( (string) $item->title );	
			}

			// echo "Processed: {$title} ({$XmlUrl} - {$i}) \n";

			// original title
			$originalTitle = '';
			if ( !empty( $item->{'sub-title'} ) )
			{
				$originalTitle = trim( (string) $item->{'sub-title'} );
				$descriptionPart1 = $originalTitle;
			}

			// year
			if ( !empty( $item->date ) )
			{
				$descriptionPart2 = (string) $item->date;
				$year = (string) $item->date;
			}

			// season
			if ( !empty( $item->{'season_number'} ) )
			{
				$descriptionPart3a = (string) $item->{'season_number'};

				if ( !empty( $item->{'episode_number'} ) )
				{
					$descriptionPart3b = (string) $item->{'episode_number'};
				}
			}

			// duration
			if ( !empty( $item['duration'] ) )
			{
				$durationsec = (string) $item['duration'];
			}

			// genre 
			if ( !empty( $item->genre ) )
			{
				// we just take the first one
				$genres = explode (', ', (string) $item->genre );
				$genre = trim($genres[0]);
			}

			// imdb data
			if ( $maybeMovie && $originalTitle && $year ) {
				$imdbData = $this->GetImdbInfoFromTitle ( $originalTitle, $year );

				if ( !empty( $imdbData[0]['imdbID'] ) ) {
					$isThisMovie = true;
				}

				// use imdb genre
				if ( !empty( $imdbData[0]['Genre'] ) ) 
				{
					// we just take the first one
					$genres = explode (', ', $imdbData[0]['Genre'] );
					$genre = ( new spored )->GetImdbGenre ( $genres[0] );
				}
			}

			// add genre to title
			$descriptionPart2 = $descriptionPart2 . ', <i>' . $genre . '</i>';

			// description
			if ( !empty( $item->desc ))
			{
				$descriptionPart5 = (string) $item->desc;
			}

			// cast
			if ( !empty( $item->actors ) )
			{
				$descriptionPart6 = (string) $item->actors;
			}

			// directors
			if ( !empty( $item->directors ) )
			{
				$descriptionPart7 = (string) $item->directors;
			}

			// do we have a movie?
			if ( $isThisMovie )
			{
				// add "movie" to the title
				$title = $this->AddMovieToTitle ( $title );
			}
				
			//make it all together
			$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbData, $isThisMovie, $PartialOnly = true );
		}
	}

	// CRAWLER SETTINGS
	// protected function crawlProPlus_old ( $StationId, $XmlUrl )
	// {
	// 	// die('KNOWN ERROR!');
	// 	$time = Time ();
	// 	$todayDate = date ( 'Ymd', $time );
		
	// 	$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		
	// 	// authentication
	// 	$ftp_server = "ftp.pop-tv.si";
	// 	$ftp_user = "popcomsi";
	// 	$ftp_pass = "wvFcfrQshARoqRwA";

	// 	// set up a connection or die
	// 	$conn_id = ftp_connect ( $ftp_server );
	// 	$login = ftp_login ( $conn_id, $ftp_user, $ftp_pass );
		
	// 	// enter passive mode and get file list -> they change file names without a standard, so we need to get file names first
	// 	$r = ftp_pasv ($conn_id, true);
	// 	$r = ftp_nlist ($conn_id, "/");
		
	// 	// does any filename match our keyword? if yes, get a file
	// 	foreach ( $r as $stationFilename )  
	// 	{
	// 		$pos = $isxml = null;
	// 		$pos = strpos ( $stationFilename, $XmlUrl ); // find OTO in the filename
	// 		$isxml = strpos ( $stationFilename, ".XML" ); // just find xml files, skip directories
			
	// 		if ( $pos !== false && $isxml !== false )
	// 		{
	// 			$ftpfileName = 'ftp://' . $ftp_user . ':' . $ftp_pass . '@ftp.pop-tv.si/' . $stationFilename;				
	// 			$ftpfileName = rawurlencode ( utf8_encode ( $ftpfileName ) );
	// 			$xml = SimpleXml_Load_File ( $ftpfileName );
	// 		}
	// 	}

		

	// 	// no data?
	// 	if ( $xml === false || !IsSet ( $xml->EVENT ) )
	// 	{
	// 		$this->informFailure ( $StationId, 'ftp.pop-tv.si: can\'t load xml: '. $XmlUrl, $todayDate );
	// 		return;
	// 	}

	// 	// die('KNOWN ERROR!');
		
	// 	// fetch data from xml
	// 	$currentDate = null;
		
	// 	foreach ( $xml->EVENT as $key => $item )
	// 	{
	// 		// get date & time
	// 		$date = substr( (string)$item->Start, 0, -9);
	// 		$time = (string)$item->Time;

	// 		// dump existing data
	// 		if ( $currentDate === null || StrToTime ( $date ) > StrToTime ( $currentDate ) )
	// 		{
	// 			$currentDate = $date;
	// 			$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
	// 		}

	// 		// update table with last update info
	// 		$scheduleModel->LastUpdateTimeTable ( $StationId );
					
	// 		$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbData = '';
			
	// 		$isThisMovie = false;
			
	// 		$year = 1900;
			
	// 		// title
	// 		if ( $item->Title != '' )
	// 		{
	// 			$title = $item->Title;
	// 			$title = trim ( $title );	
	// 		}
							
	// 		// original title
	// 		if ( $item->OriginalTitle != '' )
	// 			$descriptionPart1 = $item->OriginalTitle;
			
	// 		// year
	// 		if ( $item->Year != '' )
	// 		{
	// 			$descriptionPart2 = $item->Year;
	// 			$year = $item->Year;
	// 		}
		
	// 		// season
	// 		if ( $item->Season != 0 )
	// 		{
	// 			$descriptionPart3a = $item->Season;
	// 			$descriptionPart3b = $item->Episode;
	// 		}
			
	// 		// duration
	// 		if ( $item->Duration != 0 )
	// 			$durationsec = $item->Duration;
				
	// 		// imdb data
	// 		if ( $item->Link != '' && !empty ( $item->Link ) )
	// 		{
	// 			// get imdb id from imdb link, example http://www.imdb.com/title/tt2099467
	// 			$imdbId = null;
	// 			$parts = parse_url ( $item->Link );
				
	// 			if (!empty ( $parts ))
	// 			{
	// 				$path_parts = explode('/', $parts['path']);
					
	// 				if ( !empty ( $path_parts[2] ))
	// 					$imdbId = $path_parts[2];
	// 			}
				
	// 			if ( !empty ( $imdbId ))
	// 			{
	// 				// get imdb info from api
	// 				$imdbData = null;
	// 				$imdbData = $this->GetImdbInfo (  $imdbId, $year );	
			
	// 				// genre add to title
	// 				if ( IsSet ( $imdbData[0]['Genre'] ) && $imdbData[0]['Genre'] != '') 
	// 				{
	// 					// we just take the first one
	// 					$firstGenre = explode (', ', $imdbData[0]['Genre'] );
	// 					$firstGenre = ( new spored )->GetImdbGenre ( $firstGenre[0] );
	// 					$descriptionPart2 = $descriptionPart2 . ', <i>' . $firstGenre . '</i>';
	// 				}
	// 			}
	// 		}
				
	// 		// description
	// 		if ( $item->Synopsis != '')
	// 			$descriptionPart5 = $item->Synopsis;
			
	// 		// cast
	// 		if ( $item->Actors != '')
	// 			$descriptionPart6 = $item->Actors;			
		
	// 		// directors
	// 		if ( $item->Directors != '')
	// 			$descriptionPart7 = $item->Directors;
				
	// 		// do we have a movie?
	// 		if ( $item->TypeID == 100 || $item->TypeID == 105 )
	// 		{
	// 			// add "movie" to the title
	// 			$title = $this->AddMovieToTitle ( $title );
			
	// 			// submit movie to our movie database
	// 			$isThisMovie = true;
	// 		}				
				
	// 		//make it all together
	// 		// $this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbData, $isThisMovie, $PartialOnly = true );
	// 	}

	// 	// close connection
	// 	ftp_close ($conn_id);
	// }
	
	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>