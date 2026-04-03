<?php

class movies_Movies_Controller extends Base_Controller
{
	public function DefaultAction ( $Year, $sloTitle, $movieId )
	{
		$movieArchiveModel = Core::LoadModel ( 'movies_Movie' );
		$movie = $movieArchiveModel->GetMovie ( $movieId );
	
		if ( $movie === null )
			$this->raise404 ();
			
		$this->l = Language::Factory ( 'movies' );
		$view = new View ( 'movies/display_movie', $this );

		$view->Set ( 'Movie', $movie );

		$this->addTitle ( $movie['slo_title'] . ' (' . $Year . ') - ' . $this->l->Get ( 'Branding' ) );
		
		$movieDescription = strip_tags ( $movie['slo_desc'] );
		$movieDescription = explode ( '.', $movieDescription ); 
		$movieDescription = $this->l->Get ( 'MovieDesc' ) . $movie['imdb_title'] . ' (' . $Year . '). ' . $movieDescription[0] . '.';
		
		$this->addFacebookDescription ( $movieDescription );
		
		if ( strlen ( $movieDescription ) > 155 )
			$movieDescription = $this->l->Get ( 'MovieDesc' ) . $movie['imdb_title'] . ' (' . $Year . '). ' . $this->l->Get ( 'ArchiveBranding' );
			
		$this->addDescription (	$movieDescription );
		$this->addLocation ( 'movie' );
		
		// do we have an image?
		$imageLink = 'https://s.spored.tv/imdb/'. $movie['imdb_year'] . '/'. $movie['imdb_id'] . '.jpg';
		if ( @getimagesize ( $imageLink ) )
		{
			$view->Set ( 'ImageLink', $imageLink );
			$this->addFacebookImage ( $imageLink );
		}
		
		return $this->Display ( $view );
	}
	
	public function ShowMovieIndexAction ( )
	{
		$this->l = Language::Factory ( 'movies' );
		$view = new View ( 'movies/movie_list', $this );
		
		$this->addTitle ( $this->l->Get ( 'MovieListTitle' ) );
		$this->addDescription (	$this->l->Get ( 'MovieListDescription' ) );

		$movieArchiveModel = Core::LoadModel ( 'movies_Movie' );
		$allMovies = $movieArchiveModel->GetAllMovies ();
		$view->Set ( 'AllMovies', $allMovies );

		return $this->Display ( $view );
	}	
}

?>
