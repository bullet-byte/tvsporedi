<?php

class timetable_Movie_Model extends Model
{
	public function InsertMovie ( $imdbData, $title, $description )
	{
		// imdb stuff
		$imdb_id = $imdbData[0]['imdbID'];
		$imdb_title = $imdbData[0]['Title'];
		$imdb_year = $imdbData[0]['Year'];
		$imdb_runtime = $imdbData[0]['Runtime'];
		$imdb_genre = $imdbData[0]['Genre'];
		$imdb_director = $imdbData[0]['Director'];
		$imdb_writer = $imdbData[0]['Writer'];
		$imdb_actors = $imdbData[0]['Actors'];
		$imdb_plot = $imdbData[0]['Plot'];
		$imdb_language = $imdbData[0]['Language'];
		$imdb_country = $imdbData[0]['Country'];
		$imdb_rating = $imdbData[0]['imdbRating'];
		$imdb_lastupdate = time ();
		
		// slo title & desc
		$slo_title = str_Replace ( ', film', '', $title );
		$slo_desc = $description;
		
		// check if the movie already exists
		$movieList = $this->db->GetRows ( '
				SELECT
					imdb_id
				FROM
					movies
				WHERE
					imdb_id = ?
			',
			Array ( 's', $imdb_id )
		);
		
		if ( !empty ( $movieList ) )
		{ 
			// already exists, update some records
			$this->db->Query ( '
				UPDATE
					movies
				SET
					imdb_rating = ?,
					imdb_lastupdate = ?
				WHERE
					imdb_id = ?
				',
				Array (
					Array ( 's', $imdb_rating ),
					Array ( 'i', $imdb_lastupdate ),
					Array ( 's', $imdb_id ),
				)
			);
			
			unset ( $movieList );
		}
		else
		{	
			// not exists, insert records
			$data = Array (
			'imdb_id' => Array ( 's', $imdb_id ),
			'imdb_title' => Array ( 's', $imdb_title ),
			'imdb_year' => Array ( 's', $imdb_year ),
			'imdb_runtime' => Array ( 's', $imdb_runtime ),
			'imdb_genre' => Array ( 's', $imdb_genre ),
			'imdb_director' => Array ( 's', $imdb_director ),
			'imdb_writer' => Array ( 's', $imdb_writer ),
			'imdb_actors' => Array ( 's', $imdb_actors ),
			'imdb_plot' => Array ( 's', $imdb_plot ),
			'imdb_language' => Array ( 's', $imdb_language ),
			'imdb_country' => Array ( 's', $imdb_country ),
			'imdb_rating' => Array ( 's', $imdb_rating ),
			'imdb_lastupdate' => Array ( 'i', $imdb_lastupdate ),
			'slo_title' => Array ( 's', $slo_title ),
			'slo_desc' => Array ( 's', $slo_desc )
			);
			
			$this->db->Insert ( 'movies', $data );
		}
	}
}

?>