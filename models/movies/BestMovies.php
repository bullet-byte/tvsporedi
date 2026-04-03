<?php

class movies_BestMovies_Model extends Model
{
	public function GetBestMoviesList ( $Date, $Time, $Limit, $CacheId )
	{
		$Time = $Time - 900; // it means if movie started 15 mins ago is ok to still display it
		$Hour = date('H', $Time);
		
		$bestMovies = $this->cache->Get ( 'bestMovies-' . $CacheId . $Date . $Hour );
		
		if ( $bestMovies == null )
		{
			$bestMovies = $this->db->GetRows ( '
				SELECT
					tt.id,
					tt.time_table_date,
					tt.time_table_time,
					tt.title,
					tt.imdbid,
					tt.imdbyear,
					tt.imdbrate,
					s.title AS station_title,
					s.url_title AS station_url_title,
					m.imdb_title,
					m.slo_title,
					m.imdb_year,
					m.url,
					m.movie_id,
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
					s.url_title != \'hbo\'
				AND
					s.url_title != \'cinemax\'					
				AND
					s.url_title != \'cinemax-2\'					
				AND				
					s.url_title != \'hbo-2\'
				AND
					s.url_title != \'hbo-3\'					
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
				AND
					m.imdb_id != \'\'
				AND
					m.imdb_title != \'\'						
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
		
			$this->cache->SetWithTag ( 'bestMovies-' . $CacheId . $Date . $Hour, 'bestMovies-' . $CacheId . $Date . $Hour, $bestMovies, Cache::EXPIRE_ONE_DAY );
		
		}
		
		return $bestMovies;
	}
}

?>