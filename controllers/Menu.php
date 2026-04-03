<?php

class Menu_Controller extends Base_Controller
{
	protected $sorterModel;

	public function __construct ()
	{
		parent::__construct ();

		$this->sorterModel = Core::LoadModel ( 'Sorter' );
	}

	public function DefaultAction ()
	{
		$menuView = new View ( 'menu', $this );

		$sortedStationsArray = $this->sorterModel->GetSortedStations ();
		if ( $sortedStationsArray == null )
		{
			$menuView->Set ( 'StationsCategories', Core::LoadModel ( 'Menu' )->GetLeftMenu () );
			$menuView->Set ( 'DisplayType', 'normal' );
			Registry::Set ( 'DisplayType', 'normal' );
		}
		else
		{
			$this->l = Language::Factory ( 'menu' );

			$stations = $this->sorterModel->SortStations (
				Core::LoadModel ( 'stations_Stations' )->GetStations (
					$this->sorterModel->GetVisibleStations ()
				)
			);

			$menuView->Set ( 'Stations', $stations );
			$menuView->Set ( 'DisplayType', 'user' );
			Registry::Set ( 'DisplayType', 'user' );
		}

		return $menuView->Display ();
	}

	public function GetStationsOrderListAction ()
	{
		$view = new View ( 'stations_order', $this );
		$this->l = Language::Factory ( 'menu' );

		$visibleStations = $this->sorterModel->GetVisibleStations ();

		$stations = $this->sorterModel->SortStations ( Core::LoadModel ( 'stations_Stations' )->GetStations () );

		$view->Set ( 'Stations', $stations );
		$view->Set ( 'VisibleStations', $visibleStations );

		return $view->Display ();
	}

	public function SaveStationsOrderListAction ()
	{
		$sortedStations = $this->request->Post ( 'SortedStations' );
		$visibleStations = $this->request->Post ( 'VisibleStations' );

		if ( $sortedStations == null || $visibleStations == null || $visibleStations == '' )
			return;

		$this->sorterModel->SaveSort ( $sortedStations );
		$this->sorterModel->SaveVisibility ( $visibleStations );
	}

	public function ResetStationsOrderListAction ()
	{
		$this->sorterModel->ResetSortAndVisibility ();
	}
}

?>