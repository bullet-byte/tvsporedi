<?php

class stations_Stations_Model extends Model
{ 
	public function GetStationByUrl ( $StationUrlTitle )
	{
		$station = $this->db->GetRow ( '
			SELECT
				s.id,
				s.has_logo,
				s.title,
				s.fullname,
				s.url_title,
				s.h1_title,
				s.meta_title,
				s.meta_description,
				s.seo_text
			FROM
				stations s
			WHERE
				s.url_title = ?
			',
			Array ( 's', $StationUrlTitle )
		);

		return $station;
	}

	public function GetStations ( $VisibleStations = null )
	{
		$stations = null;

		if ( $VisibleStations == null )
		{
			$stations = $this->db->GetRows ( '
				SELECT
					s.id,
					s.has_logo,
					s.title,
					s.fullname,
					s.url_title
				FROM
					stations_categories sc
						LEFT JOIN stations s ON sc.id = s.stations_categories_id
				ORDER BY
					sc.ord ASC, s.ord ASC
			' );
		}
		else
		{
			$stations = $this->db->GetRows ( '
				SELECT
					s.id,
					s.has_logo,
					s.title,
					s.fullname,
					s.url_title
				FROM
					stations_categories sc
						LEFT JOIN stations s ON sc.id = s.stations_categories_id
				WHERE
					s.id IN (' . Implode ( ',', $VisibleStations ) . ')
				ORDER BY
					sc.ord ASC, s.ord ASC
			' );
		}

		return $stations;
	}
	
	public function GetAllStations ()
	{
		$stations = null;
		
		$stations = $this->cache->Get ( 'all_stations_list' );
		
		if ( $stations === null )
		{
			$stations = $this->db->GetRows ( '
				SELECT
					id,
					title,
					fullname,
					url_title
				FROM
					stations
				WHERE
					id != 99
				ORDER BY
					fullname
			' );
		
			$this->cache->Set ( 'all_stations_list', $stations );
		}
		
		return $stations;
	}
	
	public function GetAllStationsForSitemaps ()
	{
		$stations = null;
		
		if ( $stations === null )
		{
			$stations = $this->db->GetRows ( '
				SELECT
					id,
					title,
					fullname,
					url_title,
					last_update
				FROM
					stations
				WHERE
					id != 99
				ORDER BY
					fullname
			' );
		
		}
		
		return $stations;
	}	
	
	public function GetCrawlStations ()
	{
		$stations = null;
		
		$stations = $this->cache->Get ( 'all_stations_crawl_list' );
		
		if ( $stations === null )
		{
			$stations = $this->db->GetRows ( '
			SELECT
				s.id,
				s.crawl_action
			FROM
				stations s
			ORDER BY
				s.id ASC
			' );

			$this->cache->Set ( 'all_stations_crawl_list', $stations );
		}
		
		return $stations;
	}
}

?>