<?php

Error_Reporting ( E_ALL );
Ini_Set ( 'display_errors', '1' );

$authUser = 'masterm';
$authPass = 't3stmaster!';
$requestUser = IsSet ( $_SERVER['PHP_AUTH_USER'] ) ? $_SERVER['PHP_AUTH_USER'] : '';
$requestPass = IsSet ( $_SERVER['PHP_AUTH_PW'] ) ? $_SERVER['PHP_AUTH_PW'] : '';

if ( $requestUser !== $authUser || $requestPass !== $authPass )
{
	Header ( 'WWW-Authenticate: Basic realm="Crawler test"' );
	Header ( 'HTTP/1.0 401 Unauthorized' );
	Echo 'Unauthorized';
	Exit;
}

Header ( 'Cache-Control: no-cache, no-store, must-revalidate' );
Header ( 'Pragma: no-cache' );
Header ( 'Expires: 0' );
Header ( 'X-Accel-Buffering: no' );

Define ( 'BASE_DIR', $_SERVER['DOCUMENT_ROOT'] . '/' );
Define ( 'APP_DIR', BASE_DIR . '/app/' );
Define ( 'SYS_DIR', BASE_DIR . 'sys/' );
Define ( 'CORE_DIR', BASE_DIR . '/core/' );

Require ( CORE_DIR . 'core.php' );
$core = new Core ();
$core->Setup ( Array ( APP_DIR, SYS_DIR, CORE_DIR ) );

if ( Class_Exists ( 'Cli_Controller', false ) === false )
	Require ( dirname ( __FILE__ ) . '/../../controllers/Cli.php' );

if ( Class_Exists ( 'crawler_TimeTableTvSporediSi_Controller', false ) === false )
	Require ( dirname ( __FILE__ ) . '/../../controllers/crawler/TimeTableTvSporediSi.php' );

$tvSporediChannelMap = Array (
	'SportKlub1' => 'SportKlub+1+HD',
	'SportKlub2' => 'SportKlub+2+HD',
	'SportKlub3' => 'SportKlub+3+HD',
	'Diva' => 'DIVA+HD',
	'DiscoveryChannel' => 'Discovery+HD',
	'TravelChannel' => 'Travel+HD',
	'AnimalPlanet' => 'Animal+Planet+HD',
	'Tlc' => 'TLC+Balkan+HD',
	'CartoonNetTnt' => 'Cartoon+HD',
	'Cinestar' => 'Cinestar+1+HD',
	'NetTv' => 'Net+TV+HD',
	'PlanetTv' => 'Planet+TV+HD',
	'Tv3' => 'TV3+Medias+HD',
	'Eurosport' => 'Eurosport+1HD'
);

$tvSporediStationIds = Array ( 10, 14, 15, 16, 17, 21, 22, 27, 28, 30, 35, 36, 41, 42 );
$tvSporediRows = Array ();

$stationsModel = Core::LoadModel ( 'stations_Stations' );
$allStations = $stationsModel->GetAllStations ();
$crawlStations = $stationsModel->GetCrawlStations ();

$stationsById = Array ();
foreach ( $allStations as $station )
	$stationsById[$station['id']] = $station;

foreach ( $crawlStations as $crawlStation )
{
	$id = (int)$crawlStation['id'];
	if ( In_Array ( $id, $tvSporediStationIds ) === false )
		continue;

	$crawlAction = $crawlStation['crawl_action'];
	$channelName = IsSet ( $tvSporediChannelMap[$crawlAction] ) ? $tvSporediChannelMap[$crawlAction] : '';
	$stationTitle = IsSet ( $stationsById[$id]['title'] ) ? $stationsById[$id]['title'] : '';

	$tvSporediRows[] = Array (
		'id' => $id,
		'title' => $stationTitle,
		'crawl_action' => $crawlAction,
		'channel_id' => $channelName
	);
}

Usort ( $tvSporediRows, function ( $a, $b ) {
	if ( $a['id'] == $b['id'] )
		return 0;

	return ( $a['id'] < $b['id'] ) ? -1 : 1;
} );

$stationId = IsSet ( $_POST['StationId'] ) ? $_POST['StationId'] : '';
$channelId = IsSet ( $_POST['ChannelId'] ) ? $_POST['ChannelId'] : '';
$selectedStationIds = Array ();

if ( IsSet ( $_POST['SelectedStations'] ) && Is_Array ( $_POST['SelectedStations'] ) )
	$selectedStationIds = $_POST['SelectedStations'];

if ( $_SERVER['REQUEST_METHOD'] != 'POST' )
{
	foreach ( $tvSporediRows as $row )
		$selectedStationIds[] = (string)$row['id'];
}

$selectedStationIdsMap = Array ();
foreach ( $selectedStationIds as $selectedStationId )
	$selectedStationIdsMap[(int)$selectedStationId] = true;

$selectedTvSporediRows = Array ();
foreach ( $tvSporediRows as $row )
{
	if ( IsSet ( $selectedStationIdsMap[(int)$row['id']] ) )
		$selectedTvSporediRows[] = $row;
}

$result = null;
$runSelectedCrawler = ( IsSet ( $_POST['btnRunCrawlerSelected'] ) === true );

if ( IsSet ( $_POST['btnRunCrawler'] ) )
{
	$crawler = new crawler_TimeTableTvSporediSi_Controller ();
	$result = $crawler->CrawlSingleDebug ( (int)$stationId, $channelId );
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>Crawler test</title>
</head>
<body>
	<h1>Crawler test</h1>

	<form method="post" action="">
		<h2>TVSporedi station/channel list</h2>
		<table border="1" cellpadding="6" cellspacing="0">
			<tr>
				<th>Select</th>
				<th>Station ID</th>
				<th>Station title</th>
				<th>Crawl action</th>
				<th>TVSporedi channel ID</th>
			</tr>
			<?php foreach ( $tvSporediRows as $row ) : ?>
				<tr>
					<td>
						<input type="checkbox" class="js-channel-checkbox" name="SelectedStations[]" value="<?php echo htmlentities ( $row['id'] ); ?>"<?php if ( IsSet ( $selectedStationIdsMap[(int)$row['id']] ) ) : ?> checked="checked"<?php endif ?> />
					</td>
					<td><?php echo htmlentities ( $row['id'] ); ?></td>
					<td><?php echo htmlentities ( $row['title'] ); ?></td>
					<td><?php echo htmlentities ( $row['crawl_action'] ); ?></td>
					<td><?php echo htmlentities ( $row['channel_id'] ); ?></td>
				</tr>
			<?php endforeach ?>
		</table>
		<p>
			<input type="button" value="Select all channels" onclick="selectAllChannels(true)" />
			<input type="button" value="Deselect all channels" onclick="selectAllChannels(false)" />
		</p>

		<p>
			<label for="StationId">Station ID</label><br />
			<input type="text" id="StationId" name="StationId" value="<?php echo htmlentities ( $stationId ); ?>" />
		</p>
		<p>
			<label for="ChannelId">Channel ID</label><br />
			<input type="text" id="ChannelId" name="ChannelId" value="<?php echo htmlentities ( $channelId ); ?>" />
		</p>
		<p>
			<input type="submit" name="btnRunCrawler" value="Run crawler" />
			<input type="submit" name="btnRunCrawlerSelected" value="Run crawler for selected channels" />
		</p>
	</form>

	<?php if ( $runSelectedCrawler === true ) : ?>
		<h2>Selected channels result (live)</h2>
		<p id="all-crawler-progress">0/<?php echo Count ( $selectedTvSporediRows ); ?> done</p>
		<table border="1" cellpadding="6" cellspacing="0">
			<tr>
				<th>Station ID</th>
				<th>Station title</th>
				<th>Channel ID</th>
				<th>Total fetched</th>
				<th>Total inserted</th>
				<th>Errors</th>
			</tr>
			<?php
			@Set_Time_Limit ( 0 );
			@Ini_Set ( 'output_buffering', 'off' );
			@Ini_Set ( 'zlib.output_compression', 0 );

			while ( Ob_Get_Level () > 0 )
				@Ob_End_Flush ();

			Ob_Implicit_Flush ( true );

			$crawler = new crawler_TimeTableTvSporediSi_Controller ();
			$allRowsCount = Count ( $selectedTvSporediRows );
			$doneCount = 0;

			foreach ( $selectedTvSporediRows as $row )
			{
				$errors = Array ();
				$totalItems = 0;
				$totalInserted = 0;

				if ( Trim ( $row['channel_id'] ) == '' )
				{
					$errors[] = 'Missing channel_id mapping';
				}
				else
				{
					try
					{
						$singleResult = $crawler->CrawlSingleDebug ( (int)$row['id'], $row['channel_id'] );
						$totalItems = $singleResult['total_items'];
						$totalInserted = $singleResult['total_inserted'];
						$errors = $singleResult['errors'];
					}
					catch ( Exception $e )
					{
						$errors[] = $e->getMessage ();
					}
				}

				$doneCount++;

				echo '<tr>';
				echo '<td>' . htmlentities ( $row['id'] ) . '</td>';
				echo '<td>' . htmlentities ( $row['title'] ) . '</td>';
				echo '<td>' . htmlentities ( $row['channel_id'] ) . '</td>';
				echo '<td>' . htmlentities ( $totalItems ) . '</td>';
				echo '<td>' . htmlentities ( $totalInserted ) . '</td>';
				echo '<td>' . htmlentities ( Count ( $errors ) ) . '</td>';
				echo '</tr>';

				echo '<script>document.getElementById("all-crawler-progress").innerHTML = "' . $doneCount . '/' . $allRowsCount . ' done";</script>';
				echo str_repeat ( ' ', 2048 );
				Flush ();

				usleep ( 300000 );
			}
			?>
		</table>
	<?php endif ?>

	<script type="text/javascript">
	function selectAllChannels ( checked )
	{
		var checkboxes = document.getElementsByClassName ( 'js-channel-checkbox' );
		for ( var i = 0; i < checkboxes.length; i++ )
			checkboxes[i].checked = checked;
	}
	</script>

	<?php if ( $result !== null ) : ?>
		<h2>Result</h2>
		<p>Station ID: <?php echo htmlentities ( $result['station_id'] ); ?></p>
		<p>Channel ID: <?php echo htmlentities ( $result['channel_id'] ); ?></p>
		<p>Total fetched items: <?php echo htmlentities ( $result['total_items'] ); ?></p>
		<p>Total inserted items: <?php echo htmlentities ( $result['total_inserted'] ); ?></p>

		<?php if ( Count ( $result['errors'] ) > 0 ) : ?>
			<h3>Errors</h3>
			<ul>
				<?php foreach ( $result['errors'] as $error ) : ?>
					<li><?php echo htmlentities ( $error ); ?></li>
				<?php endforeach ?>
			</ul>
		<?php endif ?>

		<h3>Days</h3>
		<table border="1" cellpadding="6" cellspacing="0">
			<tr>
				<th>Day key</th>
				<th>Date</th>
				<th>Status</th>
				<th>Fetched</th>
				<th>Inserted</th>
				<th>URL</th>
				<th>Error</th>
			</tr>
			<?php foreach ( $result['days'] as $day ) : ?>
				<tr>
					<td><?php echo htmlentities ( $day['day_key'] ); ?></td>
					<td><?php echo htmlentities ( $day['date'] ); ?></td>
					<td><?php echo htmlentities ( $day['status'] ); ?></td>
					<td><?php echo htmlentities ( $day['items_count'] ); ?></td>
					<td><?php echo htmlentities ( $day['inserted_count'] ); ?></td>
					<td><?php echo htmlentities ( $day['url'] ); ?></td>
					<td><?php echo htmlentities ( $day['error'] ); ?></td>
				</tr>
			<?php endforeach ?>
		</table>
	<?php endif ?>
</body>
</html>
