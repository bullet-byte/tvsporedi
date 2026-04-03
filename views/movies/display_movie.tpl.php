<div class="content">
    <div class="content__right">
        <a href="<?php echo Config::Get ( 'common', 'url', 'Base' ) . 'filmi/'; ?>" title="<?php echo $this->c->l->Get ( 'MovieListTitle' ); ?>" class="movies__headlink"><?php echo $this->c->l->Get ( 'MovieListTitle' ); ?> <img src="<?php echo $this->c->urlConfig['StaticImages'] ?>arrow-narrow-right.svg" alt=""></a>
        <div class="content__header">
            <h1><?php echo $Movie['slo_title'] ?></h1>
        </div>
        <div class="program">
            <div class="content__list">
                <div class="program__wide">
                    <div class="onair__head">
                        <div class="onair__head--left"><?php echo ( $Movie['slo_title'] ) ?>, <?php echo ( $Movie['imdb_year'] ) ?><br /><?php $mainGenre = explode ( ",", $Movie['imdb_genre'] );  echo $mainGenre[0]; ?></div>
                        <div class="onair__head--share">
                            <?php // facebook & twitter ?>
                            <?php $actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
                            <?php $facebookShareLink = 'https://www.facebook.com/plugins/share_button.php?locale=sl_SI&href=' . $actual_link . '&layout=button&size=small&mobile_iframe=true&appId=346605898678'; ?>	
                            <?php $twitterShareLink = 'https://platform.twitter.com/widgets/tweet_button.html?url=' . $actual_link . '&via=sporedtv&text=' . $Movie['slo_title'] . '&hashtags=film'; ?>
                            <iframe src="<?php echo $facebookShareLink; ?>" scrolling="no" frameborder="0" allowTransparency="true" class="facebook-share-button"></iframe>
                            <iframe src="<?php echo $twitterShareLink; ?>" scrolling="no" frameborder="0" allowTransparency="true" class="twitter-share-button"></iframe>
                        </div>
                    </div>
                    <div class="movie-description">
                        <div class="program__text--content">
                        
                            <?php if ( $Movie['imdb_title'] != 'N/A' ) : ?>
                                <p>
                                    <strong><i><?php echo ( $Movie['imdb_title'] ) ?></i></strong><?php if ( $Movie['imdb_country'] != 'N/A' ) : ?>, 
                                    <?php echo ( spored::TranslateMovieCountry ( $Movie['imdb_country'] ) ); ?><?php endif; ?><?php if ( $Movie['imdb_runtime'] != 'N/A' ) : ?>, 
                                    <?php echo ( $Movie['imdb_runtime'] ); ?><?php endif; ?>
                                </p>
                            <?php endif; ?>
       
                            <?php if ( $Movie['imdb_rating'] != 'N/A' ) : ?><p><strong><a href="http://www.imdb.com/title/<?php echo ( $Movie['imdb_id'] ) ?>/" target="_blank" title="Imdb">Imdb</a> ocena</strong> <?php echo ( $Movie['imdb_rating'] ) ?></p><?php endif; ?>
                            <?php if ( $Movie['imdb_genre'] != 'N/A' ) : ?><p><strong>Žanr</strong>: <?php echo $Movie['imdb_genre'] ?></p><?php endif; ?>
                            <?php if ( $Movie['imdb_actors'] != 'N/A' ) : ?><p><strong>Igrajo</strong>: <?php echo $Movie['imdb_actors'] ?></p><?php endif; ?>
                            <?php if ( $Movie['imdb_director'] != 'N/A' ) : ?><p><strong>Režija</strong>: <?php echo $Movie['imdb_director'] ?></p><?php endif; ?>
                            <?php if ( $Movie['imdb_writer'] != 'N/A' ) : ?><p><strong>Avtorji</strong>: <?php echo spored::TranslateMovieWriter ( $Movie['imdb_writer'] ) ?></p><?php endif; ?>
                            <?php if ( $Movie['imdb_language'] != 'N/A' ) : ?><p><strong>Jezik</strong>: <?php echo spored::TranslateMovieLanguage ( $Movie['imdb_language'] ) ?></p><?php endif; ?>
                            <?php if ( !empty ( $ImageLink ) ) : ?>
                                <img loading="lazy" src="<?php echo $ImageLink; ?>" alt="<?php echo StripSlashes ( $Movie['slo_title'] ) ?> - <?php echo StripSlashes ( $Movie['imdb_title'] ) ?>" title="<?php echo ( $Movie['slo_title'] ) ?>  - <?php echo StripSlashes ( $Movie['imdb_title'] ) ?>">
                            <?php endif ?>
                        </div>
                        <div class="program__text--description">
                            <?php if ( !empty ( $NextShow ) ) : ?>
                            <h2 class="onAir">Naslednjič na sporedu:</h2>
                            <p><strong class="OnAir"><a href="/<?php echo $NextShow["station_url_title"]; ?>/<?php echo ( Date ( 'd-m-Y', StrToTime ( $NextShow['time_table_date'] ) ) ); ?>"><?php echo ( Date ( 'd.m.Y', StrToTime ( $NextShow['time_table_date'] ) ) ); ?></a></strong> ob <strong><?php echo $NextShow["time_table_time"]; ?></strong>, <a href="/<?php echo $NextShow["station_url_title"]; ?>/"><?php echo $NextShow["station_title"]; ?></a></p>
                            <?php endif ?>
                            
                            <h2>Slovenski opis filma:</h2>
                            <p><?php echo $Movie['slo_desc'] ?></p>
                            
                            <?php if ( $Movie['imdb_plot'] != 'N/A' ) : ?>
                            <h2>Originalni opis filma:</h2>
                            <p><?php echo $Movie['imdb_plot'] ?></p>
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
