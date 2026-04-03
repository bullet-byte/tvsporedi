<?php

// crwaler controler to get tv schedule for proplus tv stations
// by Tine Koloini, march 1, 2024
// run it by cron or by hand cd /usr/local/www/spored/hosts/spored.tv/; ./cli.sh www action crawler_TimeTableViasat/StartCrawlers (NOT OK)
// run it by cron or by hand cd /usr/local/www/spored/hosts/spored.tv/; /opt/alt/php56/usr/bin/php cli.php www action crawler_TimeTableViasat/StartCrawlers

class crawler_TimeTableViasat_Controller extends Cli_Controller
{
	public function StartCrawlersAction()
    {
        $map = array(
            20 => 'Tv1000',
            29 => 'ViasatExplore',
            37 => 'ViasatHistory',
            47 => 'ViasatNature',
            48 => 'EpicDrama',
        );

        $stationsModel = Core::LoadModel('stations_Stations');
        $stations = $stationsModel->GetCrawlStations();

        foreach ($stations as $station)
        {
            if (!isset($map[$station['id']])) { continue; }
            $method = $map[$station['id']].'Action';
            if (!method_exists($this, $method)) { echo "Missing action: $method for station ".$station['id']."\n"; continue; }
            $this->$method($station['id']);
            sleep(1);
        }
    }

	// STATIONS SETTINGS
	// NOTE: $XmlId values are now stored as raw strings. The encoding is handled in the crawlViasat function.

	// id = 20
	public function Tv1000Action ( $StationId )
	{
		$XmlId  = 'Viasat Kino Balkan'; // FIX: Using raw name, not pre-encoded
        $XmlUrl = 'ViasatKinoBalkan';
		$this->crawlViasat ( $StationId, $XmlId, $XmlUrl );
	}
	
	// id = 29
	public function ViasatExploreAction ( $StationId )
	{
		$XmlId = 'Viasat Explore CEE'; // FIX: Using raw name
		$XmlUrl = 'ViasatExploreCEE';
		$this->crawlViasat ( $StationId, $XmlId, $XmlUrl );
	}
	
	// id = 37
	public function ViasatHistoryAction ( $StationId )
	{
		$XmlId = 'Viasat History CEE'; // FIX: Using raw name
		$XmlUrl = 'ViasatHistoryCEE';
		$this->crawlViasat ( $StationId, $XmlId, $XmlUrl );
	}

	// id = 47
	public function ViasatNatureAction ( $StationId )
	{
		$XmlId = 'Viasat Nature CEE'; // FIX: Using raw name
		$XmlUrl = 'ViasatNatureCEE';
		$this->crawlViasat ( $StationId, $XmlId, $XmlUrl );
	}	
	
	// id = 48
	public function EpicDramaAction ( $StationId )
	{
		$XmlId = 'Epic Drama (CEE)'; // FIX: Using raw name with parentheses
		$XmlUrl = 'EpicDrama(CEE)';
		$this->crawlViasat ( $StationId, $XmlId, $XmlUrl );
	}		
		
	// CRAWLER SETTINGS
	protected function crawlViasat ( $StationId, $XmlId, $XmlUrl )
	{
		// Start with tomorrow's date and continue for up to 7 days
		$time = Time();
		$daysCrawled = 0;		
		$currentDate = date ('Y-m-d', strtotime ('+1 day', $time));
		
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );

		// These variables will track the currently loaded XML file to avoid re-downloading
		$xml = null;
		$loadedMonth = '';

		// **REWORKED CRAWL LOOP**
		// This loop now correctly handles crawling across the end of a month.
		// It will crawl for a maximum of 7 days.
		while ( $daysCrawled < 7 )
		{
			$fetchMonth = date ('m', strtotime($currentDate));
			$fetchYear = date ('Y', strtotime($currentDate));

			// **FIX: MONTH-END LOGIC**
			// If the month of the day we need to crawl is different from the month we have loaded,
			// we must download the new month's XML file.
			if ($fetchMonth !== $loadedMonth)
			{
				$loadedMonth = $fetchMonth; // Update the tracker for the currently loaded month

				// **FIX: URL ENCODING**
				// Use rawurlencode() to safely handle spaces, parentheses, and other special characters in the channel name.
				$encodedXmlId = rawurlencode($XmlId);
				
				// **FIX: CORRECT DOMAIN & URL STRUCTURE**
				// The domain is 'viasat-press.pawa.tv', not 'exports.pawa.tv'.
				// Example: https://viasat-press.pawa.tv/Viasat%20Kino%20Balkan/Slovenian/2024-07-Viasat%20Kino%20Balkan-CET.xml
				$ftpfileName = 'https://viasat-press.pawa.tv/' . $encodedXmlId . '/Slovenian/' . $fetchYear . '-' . $fetchMonth . '-' . $encodedXmlId . '-CET.xml';
				
				// Load the XML file. The '@' suppresses errors, remove it if you need to debug file loading issues.
				$xml = @SimpleXml_Load_File ( $ftpfileName, 'SimpleXMLElement', LIBXML_NOCDATA );

				// Check if the file failed to load
				if ( $xml === false )
				{
					$this->informFailure ( $StationId, 'VIASAT: can\'t load xml from: '. $ftpfileName, $currentDate );
					return; // Stop this station's crawl if the file is missing
				}
			}
			
			$dayFoundInXml = false;
			// Loop through the days in the (already loaded) XML file
			foreach ( $xml->day as $dayitem )
			{
				// Find the specific day we are looking for
				if ( (string)$dayitem['date'] === $currentDate )
				{
					$dayFoundInXml = true;

					// Clear any existing schedule data for this day
					$scheduleModel->DeleteDayTimeTable ( $StationId, $currentDate );
					
					// Update the table with the last update timestamp
					$scheduleModel->LastUpdateTimeTable ( $StationId );				
				
					// Loop through each program for this day
					foreach ( $dayitem->program as $item )
					{
						// Initialize variables
						$title = $descriptionPart1 = $descriptionPart2 = $descriptionPart3a = $descriptionPart3b = $durationsec = $descriptionPart5 = $descriptionPart6 = $descriptionPart7 = $imdbData = '';
						$year = 1900;					
						$isThisMovie = false;
						
						$time = (string)$item->startTime;
						
						// FIX: Removed sleep(10) from here. It was making the script extremely slow.
						
						// title
						if ( !empty($item->name) )
						{
							$title = trim ( (string)$item->name );	
						}
						
						// original title
						if ( !empty($item->orgName) )
							$descriptionPart1 = (string)$item->orgName;
						
						// year
						if ( !empty($item->productionYear) )
						{
							$descriptionPart2 = (string)$item->productionYear;
							$year = (int)$item->productionYear;
						}

						// season and episode
						if ( !empty($item->season) )
						{
							$descriptionPart3a = (string)$item->season;
							$descriptionPart3b = (string)$item->episode;
						}				

						// description / synopsis
						if ( !empty($item->synopsis) )
							$descriptionPart5 = (string)$item->synopsis;
						
						// cast
						if ( isset($item->cast) && isset($item->cast->castMember) )
						{
							$actors = array();
							foreach ( $item->cast->castMember as $actor )
								$actors[] = (string)$actor;
							
							if (!empty($actors)) {
								$descriptionPart6 = implode(', ', $actors);
							}
						}
					
						// directors
						if ( !empty($item->director) )
							$descriptionPart7 = (string)$item->director;
							
						// Check if it's a movie (for TV1000)
						if ( empty($item->season) && empty($item->episode) && $StationId == 20 )
						{
							$title = $this->AddMovieToTitle ( $title );

							if ( !empty($descriptionPart1) && !empty($year) )
							{
								$imdbData = $this->GetImdbInfoFromTitle ( $descriptionPart1, $year );
								sleep (1); // Pause for IMDB lookup
					
								if ( IsSet ( $imdbData[0]['Genre'] ) && $imdbData[0]['Genre'] != '' ) 
								{
									$firstGenre = explode (', ', $imdbData[0]['Genre'] );
									$firstGenre = ( new spored )->GetImdbGenre ( $firstGenre[0] );
									$descriptionPart2 = $descriptionPart2 . ', <i>' . $firstGenre . '</i>';
								}					
							}						
						
							if ( !empty($imdbData) ) 
								$isThisMovie = true;
						}

						// extra description line for History and Explore
						if ( !empty($item->bline) )
							$descriptionPart5 .= '<span class="ExtraData">'. (string)$item->bline . '</span>';						
				
						// NOTE: $durationsec is never calculated from the XML. If needed, you must get it from the source data.
						$this->SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbData, $isThisMovie, true );
					}
					
					// We found and processed the day, so we can stop searching this XML file
					break;
				}
			}

			// If the specific date was not found in the monthly XML file, stop crawling.
			if (!$dayFoundInXml) {
				break;
			}
			
			// Increment the date and the crawled days counter
			$currentDate = date ('Y-m-d', strtotime ( $currentDate . ' +1 day') );
			$daysCrawled++;
			sleep (1); // A short pause before crawling the next day
		}
	}
	
	protected function informFailure ( $StationId, $Msg, $Date )
	{
		Mail ( 'marko@popcom.si', 'crawler error', $StationId . ' . ' . $Msg . ' - ' . $Date );
	}
}

?>