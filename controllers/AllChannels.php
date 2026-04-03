<?php

class AllChannels_Controller extends Base_Controller
{
	public function DefaultAction ()
	{
		$view = new View ( 'index', $this );
		$this->l = Language::Factory ( 'index' );

		$sorterModel = Core::LoadModel ( 'Sorter' );
		$timeTableModel = Core::LoadModel ( 'timetable_TimeTable' );

		$stationsTimeTable = $sorterModel->SortStations ( $timeTableModel->GetStationsWithTimeTable ( 2, true, $sorterModel->GetVisibleStations () ) );
		$view->Set ( 'StationsTimeTable', $stationsTimeTable );
		$view->Set ( 'DateToday', spored::FormatDate ( Time (), $this->ml ) );

		$this->addTitle ( $this->l->Get ( 'PageTitle' ) );
		$this->addDescription ( $this->l->Get ( 'PageDescription' ) );

		return $this->Display ( $view );
	}
}

?>