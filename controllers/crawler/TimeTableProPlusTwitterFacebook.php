<?php

// crwaler controler to get best movie for twitter and Facebook post from schedule for proplus tv stations
// by Tine Koloini, july 22, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableProPlusTwitterFacebook/StartCrawlers

class crawler_TimeTableProPlusTwitterFacebook_Controller extends Cli_Controller
{
	public function StartCrawlersAction ()
	{
		//Memory Limit
		Ini_Set ( 'memory_limit', '512M' );
		
		// call stations.crawl_action . 'Action' for every station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$stations = $stationsModel->GetCrawlStations ();
		
		$allSchedules = array ();
		
		foreach ( $stations as $key => $station )
		{		
			$channelItems = array ();
			
			if ( $station['id'] == 1 || $station['id'] == 5 || $station['id'] == 32 )
			{
				$crawlAction = $station['crawl_action'] . 'Action';
				$channelItems = $this->$crawlAction ( $station['id'] );
				
				$allSchedules = array_merge ( $allSchedules, $channelItems );
				Sleep ( 1 );
			}
		}
		
		// we have all schedules together, now lets get a winner
		usort ( $allSchedules, function ( $a, $b ) 
		{
			return $b['ImdbRate'] - $a['ImdbRate'];
		});
		
		var_dump ( $allSchedules[0] );
		
		// get image and save it to disk
		$ImageLink = $allSchedules[0]['ImdbImage'];
		$ImageName = $allSchedules[0]['ImdbId'] . '.jpg';
		$ImagePath = ( Config::Get ( 'common', 'path', 'ImdbImagesTwitterFacebook' ) . 'FbTwitter/' );
		$this->GetImdbImage ( $ImageLink, $ImageName, $ImagePath );
	}
		
	// STATIONS SETTINGS
	// id = 1
	public function PopTvAction ( $StationId )
	{
		$allItemsForThisChannel = array ();
		$XmlUrl = 'POPTV';
		$allItemsForThisChannel = $this->crawlProPlus ( $StationId, $XmlUrl );
		return $allItemsForThisChannel;
	}
	
	// id = 5
	public function KanalAAction ( $StationId )
	{
		$allItemsForThisChannel = array ();
		$XmlUrl = 'KANAL';
		$allItemsForThisChannel = $this->crawlProPlus ( $StationId, $XmlUrl );
		return $allItemsForThisChannel;
	}	
	
	// id = 32
	public function KINOAction ( $StationId )
	{
		$allItemsForThisChannel = array ();
		$XmlUrl = 'KINO';
		$allItemsForThisChannel = $this->crawlProPlus ( $StationId, $XmlUrl );
		return $allItemsForThisChannel;
	}
	
	// CRAWLER SETTINGS
	protected function crawlProPlus ( $StationId, $XmlUrl )
	{
		$time = Time ();
		$todayDate = date ( 'Ymd', $time );
		
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		
		// authentication
		$ftp_server = "ftp.pop-tv.si";
		$ftp_user = "sporttv";
		$ftp_pass = "sp0rtt3v3";

		// set up a connection or die
		$conn_id = ftp_connect ( $ftp_server );
		$login = ftp_login ( $conn_id, $ftp_user, $ftp_pass );
		
		// enter passive mode and get file list -> they change file names without a standard, so we need to get file names first
		$r = ftp_pasv ($conn_id, true);
		$r = ftp_nlist ($conn_id, "/");
		
		// does any filename match our keyword? if yes, get a file
		foreach ( $r as $stationFilename )  
		{
			if ( strpos ( $stationFilename, $XmlUrl ) == true )
			{
				$ftpfileName = 'ftp://' . $ftp_user . ':' . $ftp_pass . '@ftp.pop-tv.si' . $stationFilename;
				$ftpfileName = Str_Replace ( '%20', 'x', $ftpfileName );
				$ftpfileName = rawurlencode ( utf8_encode ( $ftpfileName ) );
				$xml = SimpleXml_Load_File ( $ftpfileName );
			}
		}

		$allItems = array ();

		// fetch data from xml
		$time = Time ();
		$todayDate = date ( 'Y-m-d', $time );		

		foreach ( $xml->EVENT as $key => $item )
		{
			// we have a movie, with imdb link, with title, description
			if ( $item->TypeID == 100 && $item->Link != '' && $item->Synopsis != '' && $item->Title != '')
			{
				//is it today?
				$itemDate = substr( (string)$item->Start, 0, -9);
				
				if ( $itemDate == $todayDate )
				{
					foreach ( $item as $key => $value)
					{
						//get data into array
						$programItem[(string)$key] = (string)$value;
						
						//get imdb id from link
						$imdbId = null;
						$parts = parse_url ( $item->Link );
						$path_parts= explode('/', $parts['path']);
						$imdbId = $path_parts[2];			
						
						// get rate and add it to array
						$imdbInfo = $this->GetImdbInfo ( $imdbId );
						$programItem[(string)"ImdbRate"] = $imdbInfo['rating'];						
						$programItem[(string)"ImdbImage"] = $imdbInfo['image'];
						$programItem[(string)"ImdbId"] = $imdbId;
					}

					$allItems[] = $programItem;
				}
			}
		}
		
		return $allItems;

		// close connection
		ftp_close ($conn_id);
	}
	
	protected function combineSchedules ( $allSchedules, $allItemsForThisChannel )
	{
		$allItemsForThisChannel = array_merge ( $allSchedules, $allItemsForThisChannel );
		var_dump ( $allItemsForThisChannel );
	}
}

?>