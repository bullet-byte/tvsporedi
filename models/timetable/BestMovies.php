<?php

class timetable_BestMovies_Model extends Model
{
	public function GetBestMoviesList ( $Date, $Time, $Limit )
	{
		$bestMovies = $this->cache->Get ( 'bestMovies' . $Date );
		
		if ( $bestMovies == null )
		{
			$bestMovies = $this->db->GetRows ( '
				SELECT
					tt.id,
					tt.time_table_timestamp,
					tt.time_table_date,
					tt.time_table_time,
					tt.title,
					tt.imdbid,
					tt.imdbyear,
					tt.imdbrate,
					tt.deleted,
					tt.ismovie,
					s.title AS station_title,
					s.url_title AS station_url_title,
					m.imdb_title,
					m.imdb_year,
					m.imdb_genre,
					m.imdb_runtime,
					m.imdb_rating
				FROM
					time_table tt
						LEFT JOIN stations s ON tt.stations_id = s.id
						LEFT JOIN movies m ON tt.imdbid = m.imdb_id
				WHERE
					tt.time_table_date = ?
				AND
					tt.deleted != \'1\'
				AND
					tt.imdbid != \'\'							
				AND
					tt.imdbrate != \'\'			
				AND
					tt.imdbyear != \'\'
				AND
					tt.time_table_timestamp > ?
				AND
					tt.ismovie != \'0\'				
				ORDER BY
					tt.imdbrate DESC
				LIMIT ?
				',
				Array (
					Array ( 's', $Date ),
					Array ( 's', $Time ),
					Array ( 's', $Limit )
				)			
			);
		
			$this->cache->SetWithTag ( 'bestMovies' . $Date, 'bestMovies' . $Date, $bestMovies, Cache::EXPIRE_HALF_HOUR );
		
		}
		
		return $bestMovies;
	}
}

?>