<?php

class Search_Model extends Model
{
	public function Search ( $SearchTag, $Date, $VisibleStations )
	{
		if ( $SearchTag == '' )
			return null;

		$sphinx = new SphinxSearch ();

		$Date = StrToTime ( $Date );
		$hour = 0;
		if ( $Date == StrToTime ( Date ( 'Y-m-d' ) ) )
			$hour = Date ( 'H', Time () - 60 * 60 * 2 );

		$filter['time_table_timestamp'] = Array (
			MkTime ( $hour, 0, 0, Date ( 'n', $Date ), Date ( 'j', $Date ), Date ( 'Y', $Date ) ),
			MkTime ( 23, 59, 59, Date ( 'n', $Date ), Date ( 'j', $Date ), Date ( 'Y', $Date ) ),
			false
		);

		$result = $sphinx->GetResults (
			$SearchTag,
			Config::Get ( 'sphinx', 'index', 'time_table' ),
			null,
			null,
			$filter,
			Array ( SphinxSearch::SORT_ATTR_ASC, 'filter_id' ),
			null,
			$MatchMode = SphinxSearch::MATCH_ALL
		);

		if ( $result == false )
			return null;
		else
		{
			$sorterModel = new Sorter_Model ( $this->db );
			$stationsModel = new stations_Stations_Model ( $this->db );
			$timeTableModel = new timetable_TimeTable_Model ( $this->db );

			$timeTable = $timeTableModel->GetTimeTableByIds ( $result->GetIds () );
			$timeTableCount = Count ( $timeTable );

			$stations = $sorterModel->SortStations ( $stationsModel->GetStations ( $VisibleStations ) );

			$searchResults = Array ();

			foreach ( $stations as $key => $station )
			{
				$stationTimeTable = Array ();
				for ( $i = 0; $i < $timeTableCount; $i++ )
				{
					if ( $timeTable[$i]['stations_id'] == $station['id'] )
						$stationTimeTable[] = $timeTable[$i];
				}

				if ( Count ( $stationTimeTable ) > 0 )
				{
					/*$searchResults[] = Array (
						'station' => $station,
						'time_table' => $stationTimeTable
					);*/
					$stations[$key]['time_table'] = $stationTimeTable;
				}
				else
					$stations[$key]['time_table'] = null;
			}

			return $stations;
		}
	}

	public function OldSearch ( $SearchTag, $OnlyShowToday )
	{
		if ( $SearchTag == '' )
			return null;

		$stationsModel = new stations_Stations_Model ( $this->db );
		$timeTableModel = new timetable_TimeTable_Model ( $this->db );
		$sphinx = new SphinxSearch ();

		$indexName = Config::Get ( 'sphinx', 'index', 'time_table' );

		if ( $OnlyShowToday == true )
		{
			$dayFilter = Array (
				MkTime ( 0, 0, 0, Date ( 'n' ), Date ( 'j' ), Date ( 'Y' ) ),
				MkTime ( 23, 59, 59, Date ( 'n' ), Date ( 'j' ), Date ( 'Y' ) ),
				false
			);
		}

		$searchResults = Array ();
		$stations = $stationsModel->GetStations ();
		foreach ( $stations as $key => $station )
		{
			$filter = Array ( 'stations_id' => Array ( $station['id'], false ) );

			if ( $OnlyShowToday == true )
				$filter['time_table_timestamp'] = $dayFilter;

			$result = $sphinx->GetResults (
				$SearchTag,
				$indexName,
				null,
				null,
				$filter,
				//Array ( SphinxSearch::SORT_ATTR_ASC, 'time_table_timestamp' ),
				null,
				$MatchMode = SphinxSearch::MATCH_ALL
			);

			if ( $result !== false )
			{
				$timeTable = $timeTableModel->GetTimeTableByIds ( $result->GetIds () );

				$searchResults[] = Array (
					'station' => $station,
					'time_table' => $timeTable
				);
			}
		}

		return $searchResults;
	}
}

?>