<div id="StationHeader">
	<span id="Big_<?php echo $Station['url_title'] ?>" title="<?php echo $this->c->ml->Get ( 'TvSchedule', StrToUpper ( $Station['fullname'] ) ) ?>"></span>
	<h1><?php echo $this->c->ml->Get ( 'TvSchedule', StrToUpper ( $Station['fullname'] ) ) ?></h1><br /><div><?php echo $DateSpan ?></div>
</div>

<?php Include ( $this->GetTplFileName ( 'days' ) ) ?>

<div id="ScheduleItemsBox">
	<?php Include ( $this->GetTplFileName ( 'timetable/timetable_list' ) ) ?>
</div>

<br />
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