<?php

class Test_Controller extends Base_Controller
{
	public function DefaultAction ()
	{
		$view = new View ( 'test', $this );

		$stationId = '';
		$channelId = '';
		$result = null;

		if ( $this->request->Post ( 'btnRunCrawler' ) !== null )
		{
			$stationId = $this->request->Post ( 'StationId' );
			$channelId = $this->request->Post ( 'ChannelId' );

			if ( Class_Exists ( 'crawler_TimeTableTvSporediSi_Controller', false ) === false )
				Require ( dirname ( __FILE__ ) . '/crawler/TimeTableTvSporediSi.php' );

			$crawler = new crawler_TimeTableTvSporediSi_Controller ();
			$result = $crawler->CrawlSingleDebug ( (int)$stationId, $channelId );
		}

		$view->Set ( 'StationId', $stationId );
		$view->Set ( 'ChannelId', $channelId );
		$view->Set ( 'Result', $result );

		$this->addTitle ( 'Crawler test' );
		$this->addDescription ( 'TVSporedi crawler test page' );
		$this->addLocation ( 'test' );

		return $this->Display ( $view );
	}
}

?>
