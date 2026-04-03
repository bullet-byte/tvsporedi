<?php

class Default_Controller extends Base_Controller
{
	public function DefaultAction ()
	{
		$view = new View ( 'index', $this );
		$this->l = Language::Factory ( 'index' );
		$now = Time ();
		$date = Date ( 'Y-m-d' );

		// timetable on index
		$sorterModel = Core::LoadModel ( 'Sorter' );
		$timeTableModel = Core::LoadModel ( 'timetable_TimeTable' );
		$stationsTimeTable = $sorterModel->SortStations ( $timeTableModel->GetStationsWithTimeTable ( 2, true, $sorterModel->GetVisibleStations () ) );
		$view->Set ( 'StationsTimeTable', $stationsTimeTable );
		$view->Set ( 'DateToday', spored::FormatDate ( $now, $this->ml ) );

		// best movies on index
		$bestMoviesModel = Core::LoadModel ( 'movies_BestMovies' );
		$bestMovies = $bestMoviesModel->GetBestMoviesList ( $date, $now , 2, 'index-best-movies' );
		$x = count ( $bestMovies );

		if ( $x > 0 )
		{
			$view->Set ( 'bestMoviesCount', $x );
			$view->Set ( 'bestMoviesHeadline', $this->l->Get ( 'H1Title2' ) );
			$view->Set ( 'bestMovies', $bestMovies );
		}
		
		$this->addTitle ( $this->l->Get ( 'PageTitle' ) );
		$this->addDescription ( $this->l->Get ( 'PageDescription' ) );
		$this->addLocation ( 'index' );

		return $this->Display ( $view );
	}
	
	public function ListAllChannelsAction ()
	{
		$view = new View ( 'allchannels', $this );
		$this->l = Language::Factory ( 'allchannels' );

		$sorterModel = Core::LoadModel ( 'Sorter' );
		$timeTableModel = Core::LoadModel ( 'timetable_TimeTable' );

		$stationsTimeTable = $sorterModel->SortStations ( $timeTableModel->GetAllStations ( 2, true, $sorterModel->GetVisibleStations () ) );
		$view->Set ( 'StationsTimeTable', $stationsTimeTable );
		
		$this->addLocation ( 'allchanels' );		
		$this->addTitle ( $this->l->Get ( 'PageTitle' ) );
		$this->addDescription ( $this->l->Get ( 'PageDescription' ) );

		return $this->Display ( $view );
	}	
}

?>