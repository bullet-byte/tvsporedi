<?php

class Sorter_Model extends Model
{
	protected $request;
	protected $session;

	public function __construct ( $Db )
	{
		parent::__construct ( $Db );

		$this->request = Request::GetInstance ();
		$this->session = Session::GetInstance ();
	}

	public function GetVisibleStations ()
	{
		if ( $this->session->Get ( 'user_visible_stations' ) == null )
		{
			$allStations = $this->getAllStationsIds ();

			$visibleStations = $this->request->Cookie ( 'user_visible_stations' );
			if ( $visibleStations != null )
			{
				$visibleStations = Explode ( ',', $visibleStations );

				if ( $this->areStationsValid ( $visibleStations, $allStations ) == false )
				{
					$this->ResetSortAndVisibility ();

					$visibleStations = $allStations;
				}

				$this->session->Set ( 'user_visible_stations', $visibleStations );
			}
			else
				$visibleStations = $allStations;

			$this->session->Set ( 'user_visible_stations', $visibleStations );
		}

		return $this->session->Get ( 'user_visible_stations' );
	}

	public function GetSortedStations ()
	{
		if ( $this->session->Get ( 'user_stations_sort' ) == null )
		{
			$stationsSort = $this->request->Cookie ( 'user_stations_sort' );

			if ( $stationsSort != null )
			{
				$stationsSort = Explode ( ',', $stationsSort );

				if ( $this->areStationsValid ( $stationsSort, $this->getAllStationsIds () ) == false )
					$this->ResetSortAndVisibility ();
				else
					$this->session->Set ( 'user_stations_sort', $stationsSort );
			}
			else
				return null;
		}

		return $this->session->Get ( 'user_stations_sort' );
	}

	public function SaveVisibility ( $VisibleStations )
	{
		$this->session->Remove ( 'user_visible_stations' );
		$this->request->Cookie ( 'user_visible_stations', $VisibleStations, Time () + 60 * 60 * 24 * 365 );
	}

	public function SaveSort ( $SortedStations )
	{
		Parse_Str ( $SortedStations );
		$this->session->Remove ( 'user_stations_sort' );
		$this->request->Cookie ( 'user_stations_sort', Implode ( ',', $SortedStations ), Time () + 60 * 60 * 24 * 365 );
	}

	public function ResetSortAndVisibility ()
	{
		$this->session->Remove ( 'user_visible_stations' );
		$this->request->Cookie ( 'user_visible_stations', '', Time () - 60 * 60 * 24 * 100 );

		$this->session->Remove ( 'user_stations_sort' );
		$this->request->Cookie ( 'user_stations_sort', '', Time () - 60 * 60 * 24 * 100 );
	}

	public function SortStations ( $Stations )
	{
		$SortedStations = $this->GetSortedStations ();
		if ( $SortedStations == null )
			return $Stations;

		$sorted = Array ();

		$tmpStations = $Stations;
		foreach ( $SortedStations as $key => $sortedStation )
		{
			foreach ( $tmpStations as $key2 => $station )
			{
				if ( $station['id'] == $sortedStation )
					$sorted[] = $station;
			}
		}

		return $sorted;
	}
	
	protected function getAllStationsIds ()
	{
		$stationsModel = new stations_Stations_Model ( $this->db );
		$stationsAll = $stationsModel->GetStations ();
		$allStations = Array ();
		foreach ( $stationsAll as $key => $station )
			$allStations[] = $station['id'];

		return $allStations;
	}

	protected function areStationsValid ( $Stations, $AllStations )
	{
		foreach ( $Stations as $key => $value )
		{
			if ( In_Array ( $value, $AllStations ) == false )
				return false;
		}

		return true;
	}
}

?>