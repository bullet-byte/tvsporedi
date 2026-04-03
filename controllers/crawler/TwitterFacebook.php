<?php

// crwaler controler to get best movie of the day for twitter and Facebook post from schedule for proplus tv stations
// by Tine Koloini, july 22, 2016
// run it by cron or by hand cd /usr/home/janjan/dev/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableProPlusTwitterFacebook/StartCrawlers

class crawler_TwitterFacebook_Controller extends Cli_Controller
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
			return $b["ImdbRate"] >= $a["ImdbRate"];
		});
		
		// get a link from our schedule
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$ItemId = $scheduleModel->GetItemByImdbLink ( $allSchedules[0]["ImdbId"], date ("Y-m-d", strtotime ( $allSchedules[0]["Date"] ) ) );
		$itemLink = $scheduleModel->GetItem ( $ItemId["id"] );
		
		if ( $ItemId["id"] != null )
		{
			$itemLink = $itemLink['title'];
			$itemLink = str_replace(" ", "-", $itemLink);
			$itemLink = strtolower ( urlencode ( $itemLink ) );
			
			$itemLink = 'http://www.spored.tv/program/' . $itemLink . '/' . $ItemId["id"];
			
			// we only post, if the rate is 6 or higher
			if ( $allSchedules[0]['ImdbRate'] >= 6 )
			{
				
					//get genre
					$firstGenre = explode (', ', $allSchedules[0]['ImdbGenre'] );

				// let's post on twitter
					// get image
					$ImageLink = $allSchedules[0]['ImdbImage'];
									
					$contentTwitter = 'Film dneva: ' .  $allSchedules[0]['Title'] . ', ' . $allSchedules[0]['Year'] . ', ' . $firstGenre[0] . '. IMDb: ' . $allSchedules[0]['ImdbRate'] .  '. Danes ob: ' . $allSchedules[0]['Time'] . ', ' . $allSchedules[0]['ChannelName'] . ' ' . $itemLink;
					
					if ( strlen ( $contentTwitter ) <= 132)
						$contentTwitter = $contentTwitter . ' #spored';

					$consumerKey = 'wiZOpqRl5MPHiPHMrBh20KVK1';
					$consumerSecret = 'MGgYccWGyHolwuy27ARsQT3bf1QyjaMfOD31pMnyG6M7BPifZD';

					$oAuthToken = '194520423-Ow3WDLcdjTmvTAkeTMoPd3h6IfeK7KAapJHi2hCC';
					$oAuthSecret = 'gkCmmu8IpWGcv4eRv42LqhaEldIvQrrYuFBM1TemAZ6aO';
					
					
					$tweet = new TwitterOAuth ( $consumerKey, $consumerSecret, $oAuthToken, $oAuthSecret );
					$tweet->post ( 'statuses/update', Array ( 'status' => $contentTwitter ) );					
					
					// this down actually saves the image to our server, but for facebook we do not need it here as we take it from imdb
					/*
					$ImageName = $allSchedules[0]['ImdbId'] . '.jpg';
					$ImagePath = Config::Get ( 'common', 'path', 'ImdbImagesTwitterFacebook' );
					$this->GetImdbImage ( $ImageLink, $ImageName, $ImagePath );
					*/
				
				// let's post on facebook
					$facebook = new Facebook ( Array (
						'appId' => Config::Get ( 'common', 'FbAppId' ),
						'secret' => Config::Get ( 'common', 'FbAppSecret' ),
						'cookie' => true,
					) );

					//tine koloini personal access token, for a page we need to ask for a permission
					$fbAccessToken = 'CAACgXEJ00qcBAEutqNklbjmstNBJ2sfpRsNhSIMggc0V56lMBK21jm5far7xpZAhuVHap3QPU5ChFASS6FZC6UcW5Cw0PidNzKN8bpyYtvx9ElkgZBn8WuvGXwQy92OKhiCOc7CqrpcNsiCOA1Fs0rsss2sqqHmI8v89l7aXy3Fm2X2ZCRZAZB';

					$facebook->api('/338101953965?fields=access_token');
					$facebook->setAccessToken( $fbAccessToken );

					$graph_url = "https://graph.facebook.com/me/accounts?access_token=" . $fbAccessToken;

					$accounts = json_decode(file_get_contents($graph_url), true);

					$at = null;
					foreach ( $accounts['data'] as $k => $v )
					{
						if ( $v['id'] == '338101953965' )
						{
							$at = $v['access_token'];
							break;
						}
					}

					$facebook->setAccessToken( $at );
					// https://developers.facebook.com/docs/graph-api/reference/v2.7/page/feed
					// http://thinkdiff.net/facebook/essential-graph-api-of-facebook/

					try 
					{
						$wallpostpage = $facebook->api (
							'/v2.7/338101953965/feed?access_token=' . $at,
							'post',
							Array (
								'message' => 'Film dneva: ' .  $allSchedules[0]['Title'] . ', ' . $allSchedules[0]['Year'] . ', ' . $firstGenre[0] . '. Ocena IMDb: ' . $allSchedules[0]['ImdbRate'] .  '. Danes ob: ' . $allSchedules[0]['Time'] . ', na programu: ' . $allSchedules[0]['ChannelName'],
								'picture' => $ImageLink,
								'link' => $itemLink
							)
						);
					} 
					
					catch ( FacebookApiException $e ) { handy::SendEmail ( 'error@popcom.si', 'error@popcom.si', 'error@popcom.si', 'error@popcom.si', 'spored FB failed', $e->getMessage (), $e->getMessage () );	}
			}	
		}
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
		$nowDateTime = date('c',time());
		
		foreach ( $xml->EVENT as $key => $item )
		{
			// item hour
			$date = substr( (string)$item->Start, 0, -9);
			$itemTime = (string)$item->Time;
			$itemHour = date ( 'H', StrToTime ( $date . ' ' . $itemTime ));
		
			// we have a movie, with imdb link, with title, description
			if ( $item->TypeID == 100 && $item->Link != '' && $item->Synopsis != '' && $item->Title != '' && $nowDateTime < $item->Start && $itemHour >= 16)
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
						
						// get imdb info and add it to array
						$imdbInfo = $this->GetImdbInfo ( $imdbId );
						$programItem[(string)"ImdbRate"] = $imdbInfo['rating'];						
						$programItem[(string)"ImdbImage"] = $imdbInfo['image'];
						$programItem[(string)"ImdbId"] = $imdbInfo['id'];
						$programItem[(string)"ImdbGenre"] = $imdbInfo['genre'];
					}
					
					$allItems[] = $programItem;
				}
			}
		}
		
		return $allItems;
		ftp_close ($conn_id);
	}
}

?>