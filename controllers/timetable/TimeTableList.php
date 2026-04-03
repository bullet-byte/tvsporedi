<?php

class timetable_TimeTableList_Controller extends Base_Controller
{
	public function DefaultAction ( $StationUrlTitle, $Day = null, $Month = null, $Year = null )
	{
		$view = new View ( 'timetable/station', $this );
		$this->l = Language::Factory ( 'timetable/program_basic' );

		// validate station
		$stationsModel = Core::LoadModel ( 'stations_Stations' );
		$station = $stationsModel->GetStationByUrl ( $StationUrlTitle );

		if ( $station === null )
			$this->raise404 ();

		$view->Set ( 'Station', $station );

		if ( $Day === null )
		{
			$Day = Date ( 'd' );
			$Month = Date ( 'm' );
			$Year = Date ( 'Y' );
		}

		$date = $Year . '-' . $Month . '-' . $Day;
		$timeTableModel = Core::LoadModel ( 'timetable_TimeTable' );

		$days = $timeTableModel->GetTimeTableDates ( $this->ml->Get ( 'Yesterday' ), $this->ml->Get ( 'Today' ), $this->ml->Get ( 'Tomorrow' ), $this->ml->Get ( 'DaysOfWeek' ), $date );
		foreach ( $days as $key => $value )
			$days[$key]['url_link'] = $this->url->StationSchedule ( $StationUrlTitle, $value['url'] );

		$view->Set ( 'Days', $days );
		$dateSpan = spored::FormatDate ( Time () - 60 * 60 * 24, $this->ml ) . ' - ' . spored::FormatDate ( Time () + 60 * 60 * 24 * 5, $this->ml );
		$view->Set ( 'DateSpan', $dateSpan );
		
		// get current timetable
		$timeTable = $timeTableModel->GetStationTimeTable ( $station, $Full = false, $Day, $Month, $Year );
		$view->Set ( 'TimeTable', $timeTable );
		
		// we are today?
		if ( $date == Date ( 'Y-m-d' ) )
		{
			$view->Set ( 'weAreToday', $weAreToday = true );
		
			// get full timetable			
            $timeTableFull = $timeTableModel->GetStationTimeTable($station, $Full = true, $Day, $Month, $Year);
            if ($timeTableFull === null) {
                $timeTableFull = [];  // Initialize as an empty array if null
            }
			
			$scheduleCountFull = Count ( $timeTableFull );
			$scheduleCount = Count ( $timeTable );
			$timeTableFull = array_slice($timeTableFull, 0, $scheduleCountFull - $scheduleCount); // cut some items from full schedule as they are displayed in partial schedule also
			
			$view->Set ( 'TimeTableFull', $timeTableFull );	
		}		
		
		// do we have a nice image for sharing
		if ( $station['has_logo'] == '1' )
		{
			$bigImageLink = $this->urlConfig['StationImages'] . $station['url_title'] . '_big.png';
			$this->addStationImage ( $bigImageLink );
		}		
		
		if ( $date == Date ( 'Y-m-d' ) )
		{
			if ( $station['meta_title'] != '' )
				$this->addTitle ( $station['meta_title'] );
			else
				$this->addTitle ( $this->l->Get ( 'PageTitleNoDate', $station['fullname'] ) );
		}
		else
			$this->addTitle ( $this->l->Get ( 'PageTitleWithDate', Array ( $station['fullname'], Date ( 'd.m.Y', StrToTime ( $date ) ) ) ) );

		if ( $date == Date ( 'Y-m-d' ) )
			$this->addDescription ( $station['meta_description'] );
		else
			$this->addDescription ( $station['meta_description'] . ' ' . Date ( 'd.m.Y', StrToTime ( $date ) ) . '.' );
		
		if ( $station['seo_text'] != '' )
			$view->Set ( 'SeoText', $station['seo_text'] );

		$this->addLocation ( 'station' );
		return $this->Display ( $view );
	}
}

?>