<div class="content">
    <div class="content__right">
        <div class="content__header">
            <h1><?php echo StripSlashes ( $Program['title'] ) ?></h1>
        </div>
        <div class="program">
            <div class="content__list">
                <div class="program__wide">
                    <div class="onair__head">
                        <div class="onair__head--left"><?php echo $this->c->ml->Get ( 'OnAir' ) ?>: <a href="<?php echo $this->c->url->StationSchedule ( $Program['station_url_title'], Date ( 'd-m-Y', StrToTime ( $Program['time_table_date'] ) ) ) ?>"><?php echo Date ( 'd.m.Y', StrToTime ( $Program['time_table_date'] ) ) ?></a> <?php echo $this->c->ml->Get ( 'AtTime' ) ?> <?php echo $Program['time_table_time'] ?>, <a href="<?php echo $this->c->url->StationSchedule ( $Program['station_url_title'] ) ?>"><?php echo $Program['station_title'] ?></a></div>
                        <div class="onair__head--share">
                            <?php // facebook & twitter ?>
                            <?php $actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
                            <?php $facebookShareLink = 'https://www.facebook.com/plugins/share_button.php?locale=sl_SI&href=' . $actual_link . '&layout=button&size=small&mobile_iframe=true&appId=346605898678'; ?>	
                            <?php $twitterShareLink = 'https://platform.twitter.com/widgets/tweet_button.html?url=' . $actual_link . '&via=sporedtv&text=' . $Program['title'] . '&hashtags=spored'; ?>
                            <iframe src="<?php echo $facebookShareLink; ?>" scrolling="no" frameborder="0" allowTransparency="true" class="facebook-share-button"></iframe>
                            <iframe src="<?php echo $twitterShareLink; ?>" scrolling="no" frameborder="0" allowTransparency="true" class="twitter-share-button"></iframe>
                        </div>
                    </div>
                    <div class="movie-description single-movie-description">
                        <div class="program__text--content">
                            <?php echo StripSlashes ( $Program['description'] ) ?>
                        </div>
                        <div class="program__text--description">
                            <?php // image check ?>
                            <?php $weHaveImage = false; ?>
                            <?php if (  $Program['imdbid'] != '' && $Program['imdbyear'] != '' && @getimagesize ('https://s.spored.tv/imdb/'. $Program['imdbyear'] . '/'. $Program['imdbid'] . '.jpg' )) : ?>
                                <?php $weHaveImage = true; ?>
                            <?php endif; ?>
                            <?php if ( $weHaveImage == true ) : ?>
                                <img loading="lazy" src="<?php echo $ImageLink; ?>" alt="<?php echo StripSlashes ( $Program['title'] ) ?>" title="<?php echo StripSlashes ( $Program['title'] ) ?>">								
                            <?php endif ?>
                        </div>
                        <div class="links">
                            <a href="<?php echo $this->c->url->StationSchedule ( $Program['station_url_title'], Date ( 'd-m-Y', StrToTime ( $Program['time_table_date'] ) ) ) ?>" class="back"><?php echo $this->c->ml->Get ( 'Less' ) ?></a>
                            <?php if ( $Program['ismovie'] == 1 ) : ?>
                                | <a href="<?php echo $this->c->urlConfig['Base'] ?><?php echo $this->c->ml->Get ( 'AllMoviesLink' ) ?><?php echo $Program['imdb_year'] ?>/<?php echo ( ( new spored )->MakeUrlFromString ( $Program['slo_title'] ) ) ?>/<?php echo $Program['movie_id']; ?>/" class="back"><?php echo $this->c->ml->Get ( 'IsMovie' ) ?></a>
                            <?php endif ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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
    </div>
</div>