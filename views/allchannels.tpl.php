<div class="content">    
    <div class="content__right">
        <div class="content__header">
            <h1><?php echo $this->c->l->Get ( 'H1Title' ) ?></h1>
        </div>
        <div class="program">
            <div class="content__list">
                <div class="program__wide">
                    <ul class="channel__list">
                        <?php foreach ( $StationsTimeTable as $key => $station ): ?>
                            <li><a href="<?php echo $this->c->url->StationSchedule ( $station['url_title'] ) ?>" class="icon icon-<?php echo $station['url_title']; ?>" title="<?php echo $this->c->l->Get ('TvScheduleFor') ?> <?php echo $station['fullname'] ?>"><?php echo $station['fullname'] ?></a></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        </div>

        <?php if ( Registry::Get ( 'isMobile' ) ) : ?>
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
        <?php endif; ?>
    </div>
</div>