<?php foreach ( $StationsTimeTable as $key => $station ): ?>
	<?php
	$TimeTable = $station['time_table'];
	if ( $TimeTable != null ):
	?>
	<div>
		<div class="IndexListHeader">
			<a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" title="<?php echo $station['fullname'] ?>" id="White_<?php echo $station['url_title'] ?>"></a>
			<h3><?php echo $this->c->l->Get ( 'CurrentlyOn' ) ?> <a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" title="<?php echo $station['fullname'] ?>"><?php echo StrToUpper ( $station['title'] ) ?></a></h3>
			&nbsp;|&nbsp;<a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" title="<?php echo $this->c->ml->Get ( 'FullSchedule' ) ?> <?php echo $station['fullname'] ?>"><?php echo $this->c->ml->Get ( 'FullSchedule' ) ?></a>
		</div>
		<?php Include ( $this->GetTplFileName ( 'timetable/timetable_list' ) ) ?>
	</div>
		<?php if ( $station['url_title'] === 'tv-slo-1' ): ?>
			<div id="MiddleBanner">
				<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7409505484441359"
     crossorigin="anonymous"></script>
<!-- Spored Mobile -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-7409505484441359"
     data-ad-slot="8707355563"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
			</div>
		<?php endif ?>
	<?php endif ?>
<?php endforeach ?>

<div id="SeeAllChannelsMobile">
	<a href="/<?php echo $this->c->ml->Get ( 'AllStationsLink' ) ?>" alt="<?php echo $this->c->ml->Get ( 'AllStationsLinkText' ) ?>"><?php echo $this->c->ml->Get ( 'AllStationsLinkText' ) ?></a>
	|
	<a href="/<?php echo $this->c->ml->Get ( 'AllMoviesLink' ) ?>" alt="<?php echo $this->c->ml->Get ( 'AllMoviesLinkText' ) ?>"><?php echo $this->c->ml->Get ( 'AllMoviesLinkText' ) ?></a>
</div>