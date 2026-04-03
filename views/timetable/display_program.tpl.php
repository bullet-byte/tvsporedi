<h1><?php echo StripSlashes ( $Program['title'] ) ?></h1>
<div class="DetailsPage">
	
	<div class="OnAirHeader">
		<span class="OnAir">
			<?php echo $this->c->l->Get ( 'OnAir' ) ?>: <a href="<?php echo $this->c->url->StationSchedule ( $Program['station_url_title'], Date ( 'd-m-Y', StrToTime ( $Program['time_table_date'] ) ) ) ?>"><?php echo Date ( 'd.m.Y', StrToTime ( $Program['time_table_date'] ) ) ?></a> <?php echo $this->c->l->Get ( 'AtTime' ) ?> <?php echo $Program['time_table_time'] ?>, <a href="<?php echo $this->c->url->StationSchedule ( $Program['station_url_title'] ) ?>"><?php echo $Program['station_title'] ?></a>
		</span>	
		<span class="SocialShare">
			<?php // facebook & twitter ?>
			<?php $actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
			<?php $facebookShareLink = 'https://www.facebook.com/plugins/share_button.php?locale=sl_SI&href=' . $actual_link . '&layout=button&size=small&mobile_iframe=true&appId=346605898678'; ?>	
			<?php $twitterShareLink = 'https://platform.twitter.com/widgets/tweet_button.html?url=' . $actual_link . '&via=sporedtv&text=' . $Program['title'] . '&hashtags=spored'; ?>
			<iframe src="<?php echo $facebookShareLink; ?>" scrolling="no" frameborder="0" allowTransparency="true" class="facebook-share-button"></iframe>
			<iframe src="<?php echo $twitterShareLink; ?>" scrolling="no" frameborder="0" allowTransparency="true" class="twitter-share-button"></iframe>
		</span>
	</div>
	
	<p><?php echo StripSlashes ( $Program['description'] ) ?></p>

	<?php if ( $Program['imdbid'] != '' && $Program['imdbyear'] != '' ) : ?>
		<?php $ImageLink = 'http://s.spored.tv/imdb/'. $Program['imdbyear'] . '/'. $Program['imdbid'] . '.jpg'; ?>
		<?php if ( !empty ( $ImageLink ) ) : ?>
			<div class="ProgramImageBig">
				<img src="<?php echo $ImageLink; ?>" alt="<?php echo StripSlashes ( $Program['title'] ) ?>" title="<?php echo StripSlashes ( $Program['title'] ) ?>">								
			</div>
		<?php endif ?>
	<?php endif ?>
	
	<a href="<?php echo $this->c->url->StationSchedule ( $Program['station_url_title'], Date ( 'd-m-Y', StrToTime ( $Program['time_table_date'] ) ) ) ?>"><?php echo $this->c->ml->Get ( 'Less' ) ?></a>
	<?php if ( $Program['ismovie'] == 1 ) : ?>
		| <a href="<?php echo $this->c->urlConfig['Base'] ?><?php echo $this->c->ml->Get ( 'AllMoviesLink' ) ?><?php echo $Program['imdb_year'] ?>/<?php echo ( spored::MakeUrlFromString ( $Program['slo_title'] ) ) ?>/<?php echo ( spored::MakeUrlFromString ( $Program['movie_id'] ) ) ?>/"><?php echo $this->c->ml->Get ( 'IsMovie' ) ?></a>
	<?php endif ?>	
</div>