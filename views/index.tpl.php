<div class="content">
    <div class="content__right">
        <div class="content__header">
            <h1><?php echo $this->c->l->Get ( 'H1Title' ) ?></h1>
            <span class="date"><?php echo $DateToday; ?></span>
        </div>
        <div class="program">
            <?php Include ( $this->GetTplFileName ( 'timetable/list' ) ) ?>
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
        
        <?php if ( !empty ( $bestMovies )) : ?>
        <div class="movies">
            <h2><?php echo $this->c->l->Get ( 'H2Title' ) ?> <span><?php echo $bestMoviesHeadline; ?>, <?php echo $DateToday; ?></span></h2>
            <div class="movies__items">
            <?php $i = 0; foreach ( $bestMovies as $key => $bestMovie ): ?>
                <?php if ( $i < 2 ) : ?>
                <div class="movie">
                    <h3><a href="<?php echo $this->c->url->Program ( $bestMovie['title'], $bestMovie['id'] ) ?>"><?php echo $bestMovie['slo_title']; ?></a></h3>
                    <div class="when"><?php echo $this->c->ml->Get ( 'AtTime' ) ?> <?php echo $bestMovie['time_table_time'] ?> na <a href="<?php echo $this->c->url->StationSchedule ( $bestMovie['station_url_title'] ) ?>"><?php echo $bestMovie['station_title'] ?></a></div>
                    <p><i><?php echo $bestMovie['imdb_title']; ?></i>, <?php echo $bestMovie['imdb_year']; ?>, <?php echo $bestMovie['imdb_genre']; ?>, <?php echo $bestMovie['imdb_runtime']; ?>,<br /><a href="http://www.imdb.com/title/<?php echo $bestMovie['imdbid']; ?>/" target="_blank">IMDb</a> ocena: <?php echo $bestMovie['imdb_rating']; ?></p>
                    <div class="movie__img">
                        <?php if ( $bestMovie['imdbid'] != '' && $bestMovie['imdbyear'] != '' ) : ?>
                            <?php $ImageLink = 'https://s.spored.tv/imdb/'. $bestMovie['imdbyear'] . '/'. $bestMovie['imdbid'] . '.jpg'; ?>
                            <?php if ( !empty ( $ImageLink ) ) : ?>
                                <a href="<?php echo $this->c->url->Program ( $bestMovie['title'], $bestMovie['id'] ) ?>"><img loading="lazy" src="<?php echo $ImageLink; ?>" alt="<?php echo StripSlashes ( $bestMovie['title'] ) ?>" title="<?php echo StripSlashes ( $bestMovie['title'] ) ?>"></a>
                            <?php endif ?>
                        <?php endif ?>
                    </div>
                </div>
                <?php endif ?>
            <?php $i++; endforeach ?>
            </div>
        </div>
        <?php endif ?>

        <div class="mobile-footer__links">
            <ul>
                <li><a href="/<?php echo $this->c->ml->Get ( 'AllStationsLink' ) ?>" alt="<?php echo $this->c->ml->Get ( 'AllStationsLinkText' ) ?>"><?php echo $this->c->ml->Get ( 'AllStationsLinkText' ) ?></a></li>
                <li><a href="/<?php echo $this->c->ml->Get ( 'AllMoviesLink' ) ?>" alt="<?php echo $this->c->ml->Get ( 'AllMoviesLinkText' ) ?>"><?php echo $this->c->ml->Get ( 'AllMoviesLinkText' ) ?></a></li>
            </ul>
        </div>

        <div class="summary">
            <p><?php echo $this->c->l->Get ( 'SeoTextIndex' ); ?></p>
        </div>
    </div>
</div>
