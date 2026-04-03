<?php

class timetable_TimeTable_Model extends Model
{
	/*
		returns all the stations and time table list (limited to $Limit) for each station
		if $ShowNextIfLastIsShort is true, then a time table will contain $Limit + 1 items if the last item's duration is <= 10 minutes
	*/
	public function GetStationsWithTimeTable ( $Limit, $ShowNextIfLastIsShort = false, $VisibleStations = null )
	{
		$stationsModel = new stations_Stations_Model ( $this->db );
		$stations = $stationsModel->GetStations ( $VisibleStations );

		$stationsCount = Count ( $stations );
		
		for ( $i = 0; $i < $stationsCount; $i++ )
		{
			$stations[$i]['time_table'] = $this->GetStationTimeTable ( $stations[$i], $Full = false, Date ( 'd' ), Date ( 'm' ), Date ( 'Y' ), $Limit, $ShowNextIfLastIsShort );
		}
		return $stations;
	}
	
	public function GetAllStations ( $Limit, $ShowNextIfLastIsShort = false, $VisibleStations = null )
	{
		$stationsModel = new stations_Stations_Model ( $this->db );
		$stations = $stationsModel->GetAllStations ();

		$stationsCount = Count ( $stations );
		
		for ( $i = 0; $i < $stationsCount; $i++ )
		{
			$stations[$i]['time_table'] = $this->GetStationTimeTable ( $stations[$i], Date ( 'd' ), Date ( 'm' ), Date ( 'Y' ), $Limit, $ShowNextIfLastIsShort );
		}
		
		return $stations;
	}

	public function GetItem ( $ItemId )
	{
		// podrobne�ji program za en element programa, npr. film tedna na rtv slo, 14. 08. 2016
		$ThisItem = $this->cache->Get ( 'programItems_singleitem_' . $ItemId );
		
		if ( $ThisItem == null )
		{
			$ThisItem = $this->db->GetRow ( '
			SELECT
				tt.time_table_date,
				tt.time_table_time,
				tt.duration,
				tt.title,
				tt.description,
				tt.imdbid,
				tt.ismovie,				
				tt.imdbyear,
				tt.deleted,
				s.title AS station_title,
				s.url_title AS station_url_title,
				m.slo_title AS slo_title,
				m.slo_desc AS slo_desc,
				m.imdb_year AS imdb_year,
				m.movie_id AS movie_id				
			FROM
				time_table tt
					LEFT JOIN stations s ON tt.stations_id = s.id
					LEFT JOIN movies m ON tt.imdbid = m.imdb_id
			WHERE
				tt.id = ?
			',
			Array ( 'i', $ItemId )
			);
		
			$this->cache->SetWithTag ( 'programItems_singleitem_' . $ItemId, 'programItems_singleitem_' . $ItemId, $ThisItem, Cache::EXPIRE_ONE_DAY );
		}
		
		return $ThisItem;
	}
	
	public function GetItemByImdbLink ( $ImdbLink, $Date )
	{
		return $this->db->GetRow ( '
			SELECT
				tt.id
			FROM
				time_table tt
			WHERE
				tt.imdbid = ?
			AND
				tt.time_table_date = ?
			AND
				tt.deleted != \'1\'
			',
			Array (
				Array ( 's', $ImdbLink ),
				Array ( 's', $Date )
			)			
		);
	}
	
	public function GetItemByImdbId ( $imdbId )
	{
		// we use this to see if the movie from the movie list is in schedule next week
		$todayDate = time ();
		$movieSchedule = null;
		$movieScheduleDetails = null;
		
		$movieSchedule = $this->cache->Get ( 'movie_in_schedules_' . $imdbId );
		
		if ( $movieSchedule == null )
		{		
			$movieSchedule = $this->db->GetRow ( '
			SELECT
				tt.id
			FROM
				time_table tt
			WHERE
				tt.imdbid = ?
			AND
				tt.deleted != \'1\'
			AND
				tt.time_table_timestamp > ?
			ORDER BY
				tt.id ASC				
			LIMIT 1
			',
			Array (
				Array ( 's', $imdbId ),
				Array ( 's', $todayDate )
				)
			);
			
			$this->cache->SetWithTag ( 'movie_in_schedules_' . $imdbId, 'movie_in_schedules_' . $imdbId, $movieSchedule, Cache::EXPIRE_ONE_HOUR );
		}
		
		// yes, it is in schedules
		if ( !empty ( $movieSchedule['id'] ) )
		{
			// get it from cache if it is there
			$movieScheduleDetails = $this->cache->Get ( 'programItems_singleitem_' . $movieSchedule['id'] );
			
			if ( $movieScheduleDetails == null )
				$movieScheduleDetails = $this->GetItem ( $movieSchedule['id'] ) ;
		}
	
		return $movieScheduleDetails;		
	}	

	public function InsertTimeTableItem ( $StationId, $Date, $Clock, $Duration, $Title, $Description, $ImdbId, $ImdbYear, $ImdbRate, $isThisMovie, $PartialOnly )
	{
		// hour
		$Hour = date ( 'H', StrToTime ( $Date . ' ' . $Clock ));
		
		// is this movie?
		$MovieFlag = 0;
		
		if ( $isThisMovie == true )
			$MovieFlag = 1;
		
		// prepare data
		$data = Array (
			'stations_id' => Array ( 'i', $StationId ),
			'time_table_date' => Array ( 's', $Date ),
			'time_table_time' => Array ( 's', $Clock ),
			'time_table_timestamp' => Array ( 'i', StrToTime ( $Date . ' ' . $Clock ) ),
			'duration' => Array ( 'i', $Duration ),
			'title' => Array ( 's', $Title ),
			'description' => Array ( 's', $Description ),
			'imdbid' => Array ( 's', $ImdbId ),
			'imdbyear' => Array ( 's', $ImdbYear ),
			'imdbrate' => Array ( 's', $ImdbRate ),
			'ismovie' => Array ( 'i', $MovieFlag ), 
			'deleted' => Array ( 's', 0 )
		);
				
		if ( $PartialOnly == true )
		{
			if ( $Hour >= 6 ) 
				$this->db->Insert ( 'time_table', $data );
		}
		else
		{
			$this->db->Insert ( 'time_table', $data );
		}
	}

	public function DeleteDayTimeTable ( $StationId, $Date )
	{
		$this->db->Query ( '
			UPDATE
				time_table
			SET
				deleted = \'1\'
			WHERE
				stations_id = ?
				AND time_table_date = ?
			',
			Array (
				Array ( 'i', $StationId ),
				Array ( 's', $Date )
			)
		);
	}
	
	public function LastUpdateTimeTable ( $StationId )
	{
		//http://www.hashbangcode.com/blog/xml-sitemap-date-format-php
		$UpdateDate = date('c',time());
		
		$this->db->Query ( '
			UPDATE
				stations
			SET
				last_update = ?
			WHERE
				id = ?
			',
			Array (
				Array ( 's', $UpdateDate ),
				Array ( 'i', $StationId )
			)
		);
	}	
	
	public function GetStationTimeTable ( $Station, $Full, $Day, $Month, $Year, $Limit = null, $ShowNextIfLastIsShort = false, $oneDaySchedule = false )
	{
		// osnovna stran - vsi elementi programa za en dan npr. poptv, 14. 08. 2016
		$todayDate = Date ( 'Y-m-d' );
		$selectedDate = $Year . '-' . $Month . '-' . $Day;

		$sql = '
			SELECT
				tt.id,
				tt.time_table_time AS `time`,
				tt.time_table_timestamp AS `timestamp`,
				tt.duration,
				tt.title,
				tt.description,
				tt.imdbid,
				tt.imdbyear
			FROM
				time_table tt
			WHERE
				tt.stations_id = ?
				AND tt.time_table_date = ?
				AND tt.deleted = \'0\'
			ORDER BY
				tt.time_table_time ASC
		';

		$schedule = $this->db->GetRows (
			$sql,
			Array (
				Array ( 'i', $Station['id'] ),
				Array ( 's', $selectedDate )
			)
		);

		if ( $schedule == null )
			return null;
	
		if ( $todayDate == $selectedDate )
		{
			$filteredSchedule = Array ();

			$now = Time ();
			//$now = $now + 29000;
			//echo date('Y-m-d h:i:s', $now);
		
			$previousItem = null;
			$scheduleCount = Count ( $schedule );
			
			$newI = 0;
			
			if ( $schedule[$scheduleCount-1]['timestamp'] < $now && $Full == false  ) // are we are at the last item of the today's schedule?
			{
				if ( $now - $schedule[$scheduleCount-1]['timestamp'] > 7200 ) // is the last item more than 2 hours already on schedule? // like it is 9.50 pm and the last item on display was 7.50 pm
				{	
					$schedule = Array ();						
				}
				else
				{
					$schedule = array_slice ($schedule, $scheduleCount-1); // take the last element from schedule
					$schedule[0]['first'] = true; // lets say it is first so that it is higlighted					
				};
			}		
			else 
			{
				for ( $i = 0; $i < $scheduleCount; $i++ )
				{			
					if ( $schedule[$i]['timestamp'] > $now )
					{
						if ( $previousItem == null )
						{
							$previousItem = true;
							if ( IsSet ( $schedule[$i - 1] ) )
							{
								$filteredSchedule[$newI] = $schedule[$i - 1];
								$filteredSchedule[$newI]['first'] = true;
								$newI++;
							}
						}

						$filteredSchedule[$newI] = $schedule[$i];
						$filteredSchedule[$newI]['first'] = false;
						$newI++;
					}
				}

			if ( $Full == false )
				$schedule = $filteredSchedule;
			}
		}

		if ( $Limit !== null )
		{
			$schedule = Array_Chunk ( $schedule, $Limit );

			//	$Limit is true, so we only return $Limit number of time table items.
			//	And if $ShowNextIfLastIsShort is true we add one extra item to the result, if the last item's duration is less then 10 minutes

			if ( $ShowNextIfLastIsShort == true )
			{
				if ( IsSet ( $schedule[1] ) )
				{
					$lastStart = $schedule[0][1]['timestamp'];
					$nextStart = $schedule[1][0]['timestamp'];

					if ( $nextStart - $lastStart <= 600 ) // 600 seconds == 10 minutes
						$schedule = Array_Merge ( $schedule[0], Array ( $schedule[1][0] ) );
					else
						$schedule = $schedule[0];
				}
				else
					@$schedule = $schedule[0];
			}
			else
				@$schedule = $schedule[0];
		}

		return $schedule;
	}

	public function GetTimeTableByIds ( $Ids )
	{
		$sql = '
			SELECT
				tt.id,
				tt.time_table_time AS `time`,
				tt.time_table_timestamp AS `timestamp`,
				tt.duration,
				tt.title,
				tt.description,
				tt.imdbid,
				tt.imdbyear,
				tt.stations_id
			FROM
				time_table tt
			WHERE
				tt.id IN (' . Implode ( ',', $Ids ) . ')
			ORDER BY
				tt.id ASC
		';

		return $this->db->GetRows ( $sql );
	}

	public function GetTimeTableDates ( $YesterdayString, $TodayString, $TomorrowString, $DaysOfWeek, $SelectedDate )
	{
		$time = Time () - 60 * 60 * 24;
		$dates = Array ();
		for ( $i = 0; $i < 7; $i++ )
		{
			$day = '';
			if ( $i === 0 )
				$day = $YesterdayString;
			else if ( $i === 1 )
				$day = $TodayString;
			else if ( $i === 2 )
				$day = $TomorrowString;
			else
				$day = $DaysOfWeek[Date ( 'N', $time ) - 1];

			$dates[$i] = Array (
				'url' => Date ( 'd-m-Y', $time ),
				'display' => Date ( 'd.m.Y', $time ),
				'day' => $day,
				'selected' => ( Date ( 'Y-m-d', $time ) == $SelectedDate ? true : false )
			);

			$time += 60 * 60 * 24 + 1;
		}

		return $dates;
	}
	
}

?>