<?php

class timetable_Program_Controller extends Base_Controller
{
	public function DefaultAction ( $UrlTitle, $ProgramId )
	{
		$timeTableModel = Core::LoadModel ( 'timetable_TimeTable' );
		$program = $timeTableModel->GetItem ( $ProgramId );

		if ( $program === null )
			$this->raise404 ();

		$view = new View ( 'timetable/program_detailed', $this );
		$this->l = Language::Factory ( 'timetable/program_detailed' );

		$view->Set ( 'Program', $program );

		$this->addTitle ( ( $program['title'] . ' - ' . Date ( 'd.m.Y', StrToTime ( $program['time_table_date'] ) ) . ' - ' . $program['time_table_time'] . ' - ' . $program['station_title'] ) );

		// description
		$scheduleDescription = $this->l->Get ( 'PageDescription', Array ( $program['title'], Date ( 'd.m.Y', StrToTime ( $program['time_table_date'] ) ), $program['time_table_time'], $program['station_title'] ));
		$this->addDescription ( $scheduleDescription );
		
		// facebook description
		if ( $program['ismovie'] == 1 )
		{
			$itemDescription = strip_tags ( $program['slo_desc'] );
			$itemDescription = explode ( '.', $itemDescription );
			if (isset ($itemDescription[1])) {
                $itemDescription = ' ' . $itemDescription[0] . $itemDescription[1] . '.';
            }
            else {
                $itemDescription = ' ' . $itemDescription[0] . '.';
            }
            //$itemDescription = ' ' . $itemDescription[0] . '.' . $itemDescription[1] . '.';
		}
		else
		{
			$itemDescription = strip_tags ( $program['description'] );
			$itemDescription = explode ( '.', $itemDescription );
            if (isset ($itemDescription[1])) {
                $itemDescription = ' ' . $itemDescription[0] . $itemDescription[1] . '.';
            }
            else {
                $itemDescription = ' ' . $itemDescription[0] . '.';
            }
			//$itemDescription = ' ' . $itemDescription[0] . $itemDescription[1] . '.';
		}
			
		$this->addFacebookDescription ( $scheduleDescription . $itemDescription );

		// do we have an image?
		$imageLink = 'https://s.spored.tv/imdb/'. $program['imdbyear'] . '/'. $program['imdbid'] . '.jpg';
		if ( @getimagesize ( $imageLink ) )
		{
			$view->Set ( 'ImageLink', $imageLink );
			$this->addFacebookImage ( $imageLink );
		}

		return $this->Display ( $view );
	}
}

?>