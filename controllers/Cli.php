<?php

class Cli_Controller extends Controller
{
	protected $db;
	protected $cache;

	public function __construct ()
	{
		$this->db = MySqlDatabase::GetInstance ( 'spored' );
		Registry::Set ( 'db', $this->db );

		$this->cache = Cache::GetInstance ();
	}
	
	public function SetTvItem ( $StationId, $currentDate, $time, $title, $descriptionPart1, $descriptionPart2, $descriptionPart3a, $descriptionPart3b, $durationsec, $descriptionPart5, $descriptionPart6, $descriptionPart7, $imdbData, $isThisMovie, $PartialOnly )
	{
		//new items
		$description = $descriptionPart3 = $duration = $ImdbId = $finalImdbLink = $imdbLink = $ImdbYear = $ImdbRate = '';
		
		// original title
		if ( $descriptionPart1 != '' )
			$descriptionPart1 = '<b><i>' . $descriptionPart1 . '</i></b>';
			
		// year
		if ( $descriptionPart2 != '' && $descriptionPart1 != '' )
			{ $descriptionPart2 = ', ' . $descriptionPart2;	}
		else
			{ $descriptionPart2 = ''; }
		
		// season
		if ( $descriptionPart3a != '' && $descriptionPart3b != '')
		{
			if ( $descriptionPart1 == '' && $descriptionPart2 == '' )
				$descriptionPart3 = '<b>' . $descriptionPart3a . '</b>. sezona, <b>' . $descriptionPart3b . '.</b> del' . '</b>';
			else
				$descriptionPart3 = ', <b>' . $descriptionPart3a . '</b>. sezona, <b>' . $descriptionPart3b . '.</b> del' . '</b>';
		}
		
		// duration
		if ( $durationsec != '' )
			$duration = round ( $durationsec / 60 ) ;
		
		if ( $descriptionPart1 == '' && $durationsec != '' )
			$durationsec = '';
		
		if ( $durationsec != '')
		{
			if ( $duration > 3 )
				$durationsec = ', ' . $duration . ' min';
		}
				
		// imdb
		if ( $imdbData != '' && $imdbData != null )
		{			
			if ( $imdbData[0]['Link'] != '' )
			{
				$finalImdbLink = ', <a target="_blank" href="' . $imdbData[0]['Link'] . '">IMDb</a>'; // the one we display on website
						
				if ( $imdbData[0]['imdbRating'] != '' && $imdbData[0]['imdbRating'] != 'N/A' )
				{
					$imdbRate = (string)$imdbData[0]['imdbRating'];
					$finalImdbLink = $finalImdbLink . ' ocena: ' . $imdbRate;
					
					$ImdbRate = (string)$imdbData[0]['imdbRating'];
				}
			}
			
			if ( $imdbData[0]['Year'] != '' )
				$ImdbYear = $imdbData[0]['Year'];
				
			if ( $imdbData[0]['Poster'] != '' && $imdbData[0]['Poster'] != 'N/A')
			{
				$ImagePath = $ImageLink = $ImageName = '';

				// save to disk
				$ImageLink = $imdbData[0]['Poster'];
				$ImageName = $imdbData[0]['imdbID'] . '.jpg';
				$ImagePath = Config::Get ( 'common', 'path', 'ImdbImages' ) . $imdbData[0]['Year'] . '/';
				$this->GetImdbImage ( $ImageLink, $ImageName, $ImagePath );
				
				// name for database
				$ImdbId = $imdbData[0]['imdbID'];			
			}
			
			$imdbLink = $finalImdbLink;
		}
		
		// spacer
		$spacer = '<div class="Spacer"></div>';
			
		// cast
		if ( $descriptionPart6 != '')
			$descriptionPart6 = '<b><i>Igrajo</i></b>: '.$descriptionPart6;			
		
		// directors
		if ( $descriptionPart7 != '')
			$descriptionPart7 = ', <b><i>Režija</i></b>: '. $descriptionPart7;		
				
		// all together
		$description = '<ul><li>' . $descriptionPart1 . $descriptionPart2 . $descriptionPart3 . $durationsec . $imdbLink . '</li>' . $spacer . '<li>' . $descriptionPart5 . '</li>' . $spacer . '<li>' . $descriptionPart6 . $descriptionPart7 . '</li></ul>';
		
		if ( $description == '<ul><li></li><div class="Spacer"></div><li></li><div class="Spacer"></div><li></li></ul>' ) // we have no data
			$description = '';
		
		// insert into schedule database
		sleep ( 0.1 );
		$scheduleModel = new timetable_TimeTable_Model ( $this->db );
		$scheduleModel->InsertTimeTableItem ( $StationId, $currentDate, $time, $duration, $title, $description, $ImdbId, $ImdbYear, $ImdbRate, $isThisMovie, $PartialOnly );
		
		// insert into movie database
		if ( $StationId === 1 || $StationId === 2 || $StationId === 3 || $StationId === 5 || $StationId === 9 || $StationId === 19  || $StationId === 20 || $StationId === 30 || $StationId === 31 || $StationId === 32 || $StationId === 43 || $StationId === 44 || $StationId === 45 || $StationId === 46 )
		{
			if ( $isThisMovie == true && $imdbData != '' )
			{
				sleep ( 1 );
				$movieModel = new movies_Movie_Model ( $this->db );
				$movieModel->InsertMovie ( $imdbData, $title, $descriptionPart5 );
			}
		}
	}	
	
	public function GetImdbInfo ( $imdbId, $year )
	{
		$imdbInfo = array ();
		
		$json_string = File_Get_Contents ( 'https://private.omdbapi.com/?i='. $imdbId . '&plot=full&apikey=b5d1e4fb&r=json' ); 
   		$parsed_json = json_decode($json_string);
		
		if ( !empty ( $parsed_json ) && $parsed_json->{'Response'} != 'False' )
			$imdbInfo = $this->PopulateImdbArray ( $year, $parsed_json );
		else
		{
			// let's try again if the site is down, we do not retry if the movie is not in the database
			if ( $parsed_json->{'Response'} != 'False' )
			{
				sleep ( 1 );
				$json_string = File_Get_Contents ( 'https://private.omdbapi.com/?i='. $imdbId . '&plot=full&apikey=b5d1e4fb&r=json' ); 
				$parsed_json = json_decode($json_string);
			}
				
			if ( !empty ( $parsed_json ) )
				$imdbInfo = $this->PopulateImdbArray ( $year, $parsed_json );			
		}
			
		sleep ( 0.5 );
		return $imdbInfo;
	}
	
	public function GetImdbInfoFromTitle ( $title, $year )
	{
		$imdbInfo = array ();
		$title = str_replace("&#39;", "'", $title); // this is some sort of a bug; if a title contains apostrophe omdbapi fails
		$title = urlencode ( $title );
		$json_string = File_Get_Contents ( 'https://private.omdbapi.com/?t='. $title . '&y=' . $year . '&type=movie&plot=full&apikey=b5d1e4fb&r=json' ); // this is for movies only
   		$parsed_json = json_decode($json_string);
				
		if ( !empty ( $parsed_json ) && $parsed_json->{'Response'} != 'False' )
			$imdbInfo = $this->PopulateImdbArray ( $year, $parsed_json );
		else
		{
			$imdbInfo = null;
			
			// let's try again if the site is down, we do not retry if the movie is not in the database
			if ( $parsed_json->{'Response'} != 'False' )
			{
				sleep ( 1 );
				$json_string = File_Get_Contents ( 'https://private.omdbapi.com/?t='. $title . '&y=' . $year . '&type=movie&plot=full&apikey=b5d1e4fb&r=json' ); // this is for movies only
				$parsed_json = json_decode($json_string);
			}
				
			if ( !empty ( $parsed_json ) )
				$imdbInfo = $this->PopulateImdbArray ( $year, $parsed_json );				
		}

		sleep ( 0.5 );
		return $imdbInfo;
	}	
	
	/* ORGINA TINE --> public function GetImdbImage ( $ImageLink, $ImageName, $ImagePath )
	{
		Core::LoadThirdPartyLib ( 'wideimage/WideImage.php' );
		
		@$image = File_Get_Contents ( $ImageLink );

		if ( $image == FALSE ) 
		{
			return null;
		} else	{
			$image = WideImage::load ( $image );
			$image = $image->resize ( 300, 400, 'inside', 'down' );				
			$fileName = $ImageName;
			$image->saveToFile ( $ImagePath . $fileName, 95 );
		}
	}	*/
    
    public function GetImdbImage ( $ImageLink, $ImageName, $ImagePath )
    {
        Core::LoadThirdPartyLib ( 'wideimage/WideImage.php' );
        @$image = File_Get_Contents ( $ImageLink );
        if ( $image == FALSE ) { return null; }
        $dir = rtrim($ImagePath, '/');
        if ( !is_dir($dir) ) { @mkdir($dir, 0775, true); }
        $file = $dir . '/' . $ImageName;
        if ( file_exists($file) ) { return $file; }
        $image = WideImage::load ( $image );
        $image = $image->resize ( 300, 400, 'inside', 'down' );
        $image->saveToFile ( $file, 95 );
        return $file;
    }
	
	public function PopulateImdbArray ( $year, $parsed_json )
	{
		foreach ( $parsed_json as $key => $value)
		{
			//get data into array
			$imdbItem[$key] = $value;
		}
				
		$imdbInfo[] = $imdbItem;
		
		if ( $imdbInfo[0]["Response"] != "False" )
		{
			// we add some our stuff
			$imdbInfo[0]['Link'] = 'https://www.imdb.com/title/'. $parsed_json->imdbID . '/';
			$imdbInfo[0]['Year'] = (string)$year;
		}
		else
		{
			$imdbInfo = null;
		}
		
		return $imdbInfo;
	}
	
	public function IsThisMovie ( $MovieTitle )
	{
		$isThisMovie = false;
		
		if ( strpos ( $MovieTitle, 'film' ) !== false || strpos ( $MovieTitle, 'Film' ) !== false )
		{
			$isThisMovie = true;
		}		
		
		return $isThisMovie;
	}
	
	public function AddMovieToTitle ( $title )
	{
		$title = $title . ', film';
		return $title;
	}	
}

?>