<?php

class Search_Controller extends Base_Controller
{
	public function __construct ()
	{
		parent::__construct ();

		$this->l = Language::Factory ( 'search' );
	}

	public function DefaultAction ( $SearchTag, $Day = null, $Month = null, $Year = null )
	{
		$view = new View ( 'search', $this );

		$SearchTag = UrlDecode ( $SearchTag );
		$SearchTag = Trim ( $SearchTag );
		$SearchTag = Preg_Replace ( '/\s+/', ' ', $SearchTag );
		$SearchTag = Str_Replace ( '-', ' ', $SearchTag );
		$SearchTag = Str_Replace ( '  ', ' -', $SearchTag );
		$SearchTag = html::StripHtml ( $SearchTag );

		if ( $Day == null )
		{
			$Day = Date ( 'd' );
			$Month = Date ( 'm' );
			$Year = Date ( 'Y' );
		}

		$date = $Year . '-' . $Month . '-' . $Day;

		if ( $SearchTag != '' )
		{
			$sorterModel = Core::LoadModel ( 'Sorter' );
			$searchModel = Core::LoadModel ( 'Search' );

			$visibleStations = $sorterModel->GetVisibleStations ();

			$searchResults = $searchModel->Search ( $SearchTag, $date, $visibleStations );

			$view->Set ( 'StationsTimeTable', $searchResults );

			if ( $searchResults !== null ) 
			{
				$this->addTitle ( ucfirst ( $SearchTag ) );
				$this->addDescription ( $this->l->Get ( 'CurrentlyOn' ) .  $SearchTag . '.');
			}
			else
			{
				$this->addTitle ( ucfirst ( $SearchTag ) );
				$this->addDescription ( $this->l->Get ( 'NoResults' ) . $SearchTag . '.' );
			}

			$this->addPageProperty ( 'SearchTag', $SearchTag );
		}
		else
			$this->addTitle ( $this->l->Get ( 'EnterSearchTerm' ) )->addDescription ( ( $this->l->Get ( 'EnterSearchTerm' ) . $SearchTag . '.' ) );

		$timeTableModel = Core::LoadModel ( 'timetable_TimeTable' );
		$days = $timeTableModel->GetTimeTableDates ( $this->ml->Get ( 'Yesterday' ), $this->ml->Get ( 'Today' ), $this->ml->Get ( 'Tomorrow' ), $this->ml->Get ( 'DaysOfWeek' ), $date );
		foreach ( $days as $key => $value )
			$days[$key]['url_link'] = $this->url->SearchResults ( $SearchTag, $value['url'] );
		$view->Set ( 'Days', $days );

		$view->Set ( 'SearchTag', $SearchTag );

		return $this->Display ( $view );
	}

	public function RedirectToSearchResultsAction ()
	{
		$this->response->HttpsRedirect ( $this->url->SearchResults ( $this->request->Get ( 'txtSearch' ), $cbOnlyShowToday ) );
	}
}

?>


