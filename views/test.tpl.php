<div class="content">
	<div class="content__right">
		<div class="content__header">
			<h1>Crawler test</h1>
		</div>

		<div class="summary">
			<form method="post" action="">
				<p>
					<label for="StationId">Station ID</label><br />
					<input type="text" id="StationId" name="StationId" value="<?php echo htmlentities ( $StationId ); ?>" />
				</p>
				<p>
					<label for="ChannelId">Channel ID</label><br />
					<input type="text" id="ChannelId" name="ChannelId" value="<?php echo htmlentities ( $ChannelId ); ?>" />
				</p>
				<p>
					<input type="submit" name="btnRunCrawler" value="Run crawler" />
				</p>
			</form>
		</div>

		<?php if ( $Result !== null ) : ?>
		<div class="summary">
			<h2>Result</h2>
			<p>Station ID: <?php echo htmlentities ( $Result['station_id'] ); ?></p>
			<p>Channel ID: <?php echo htmlentities ( $Result['channel_id'] ); ?></p>
			<p>Total fetched items: <?php echo htmlentities ( $Result['total_items'] ); ?></p>
			<p>Total inserted items: <?php echo htmlentities ( $Result['total_inserted'] ); ?></p>

			<?php if ( Count ( $Result['errors'] ) > 0 ) : ?>
				<h3>Errors</h3>
				<ul>
					<?php foreach ( $Result['errors'] as $error ) : ?>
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
				<?php foreach ( $Result['days'] as $day ) : ?>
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
		</div>
		<?php endif ?>
	</div>
</div>
