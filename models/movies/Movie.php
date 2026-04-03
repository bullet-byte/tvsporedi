<?php

class movies_Movie_Model extends Model
{
	public function GetMovie ( $movieId )
	{
		$ThisMovie = $this->cache->Get ( 'movies_singlemovie_' . $movieId );
		
		if ( $ThisMovie == null )
		{
			$ThisMovie = $this->db->GetRow ( '
				SELECT
					imdb_id,
					imdb_title,
					imdb_year,
					imdb_runtime,
					imdb_genre,
					imdb_director,
					imdb_writer,
					imdb_actors,
					imdb_plot,
					imdb_language,
					imdb_country,
					imdb_rating,
					slo_title,
					slo_desc				
				FROM
					movies
				WHERE
					movie_id = ?
				',
			Array (
				Array ( 'i', $movieId )
				)
			);
		
			$this->cache->SetWithTag ( 'movies_singlemovie_' . $movieId, 'movies_singlemovie_' . $movieId, $ThisMovie, Cache::EXPIRE_ONE_DAY );
		}
		
		return $ThisMovie;		
	}

	public function InsertMovie ( $imdbData, $title, $description )
	{
		// imdb stuff
		$imdb_id = $imdbData[0]['imdbID'];
		$imdb_title = $imdbData[0]['Title'];
		$imdb_year = $imdbData[0]['Year'];
		$imdb_runtime = $imdbData[0]['Runtime'];
		$imdb_genre = ( new spored )->GetImdbGenre ( $imdbData[0]['Genre'] );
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
		$slo_title = str_Replace ( 'Film tedna:', '', $slo_title );		
		$slo_title = trim ( $slo_title );		
		
		$slo_desc = $description;
		// rtvslo da v description precej enga sranja
		// žal tole spodej ne dela
		/*
		preg_match ("/Leto(.*?)Igrajo:/", $slo_desc, $match );
		$slo_desc = str_Replace ( $match, 'Igrajo:', $slo_desc );
		*/

		// check if the movie already exists
		$movieList = null;
		
		$movieList = $this->cache->Get ( 'movies_singlemovie_imdb_' . $imdb_id );
		
		if ( $movieList == null )
		{		
			$movieList = $this->db->GetRow ( '
				SELECT
					imdb_id
				FROM
					movies
				WHERE
					imdb_id = ?
			',
			Array ( 's', $imdb_id )
			);
			
			$this->cache->SetWithTag ( 'movies_singlemovie_imdb_' . $imdb_id, 'movies_singlemovie_imdb_' . $imdb_id, $movieList, Cache::EXPIRE_ONE_DAY );
		}
	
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
			'slo_desc' => Array ( 's', $slo_desc ), 
			'url' => Array ( 's', ( new spored )->MakeUrlFromString ( $slo_title ) )
			);
			
			$this->db->Insert ( 'movies', $data );
		}
	}
	
	public function GetAllMoviesForSitemaps ()
	{
		$AllMoviesForSitemaps = $this->db->GetRows ( '
				SELECT
					imdb_id,
					imdb_title,
					imdb_year,
					imdb_lastupdate,
					slo_title,
					url,
					movie_id		
				FROM
					movies
				'
			);
		
		return $AllMoviesForSitemaps;
	}

	public function GetAllMovies ()
	{
		$AllMoviesForMovieList = $this->cache->Get ( 'movies_list' );
		
		if ( $AllMoviesForMovieList == null )
		{
			$AllMoviesForMovieList = $this->db->GetRows ( '
			SELECT
				imdb_year,
				imdb_title,
				imdb_year,
				slo_title,
				url,
				movie_id
			FROM
				movies
			ORDER BY
				slo_title ASC					
				'
			);
			
			$this->cache->SetWithTag ( 'movies_list', 'movies_list', $AllMoviesForMovieList, Cache::EXPIRE_ONE_DAY );
		}
		
		return $AllMoviesForMovieList;	
	}
}

?>