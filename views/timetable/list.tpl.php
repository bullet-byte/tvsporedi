<?php foreach ( $StationsTimeTable as $key => $station ): ?>
    <?php
        $TimeTable = $station['time_table'];
        if ( $TimeTable != null ):
        ?>
    <div class="content__list">
        <div class="program__box">
            <a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" class="program__link icon-<?php echo $station['url_title'] ?>" title="<?php echo $station['fullname'] ?>"><?php echo $station['fullname'] ?></a>
            
            <div class="program__box--header">
                <div class="title">
                    <h3><?php echo $this->c->l->Get ( 'CurrentlyOn' ) ?> <a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" title="<?php echo $station['fullname'] ?>"><?php echo StrToUpper ( $station['title'] ) ?></a></h3>
                    <a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" title="<?php echo $this->c->ml->Get ( 'FullSchedule' ) ?> <?php echo $station['fullname'] ?>" class="more"><?php echo $this->c->ml->Get ( 'FullSchedule' ) ?></a>
                </div>
            </div>
            <?php Include ( $this->GetTplFileName ( 'timetable/program_basic' ) ) ?>
        </div>
        <?php if ( $station['url_title'] === 'tv-slo-1' && Registry::Get ( 'isMobile' ) ): ?>
            <div class="center__item">
                <div class="center__item--mobile"><script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7409505484441359"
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
</script></div>
            </div>
        <?php endif ?>
    </div>
	<?php endif ?>
<?php endforeach ?>