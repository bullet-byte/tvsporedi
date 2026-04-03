<div class="content">
    <div class="content__right">
        <div class="program">
            <div class="content__list">
                <div class="program__box--subtitle">
                    <span class="program__link icon-<?php echo $Station['url_title'] ?>"></span>
                    
                    <h1><?php if ( $Station['h1_title'] !== '' ) : ?><?php echo $Station['h1_title']; ?><?php else : ?><?php echo $this->c->ml->Get ( 'TvSchedule', StrToUpper ( $Station['fullname'] ) ) ?><?php endif; ?></h1>
                    <p><?php echo $DateSpan ?></p>
                </div>

                <?php Include ( $this->GetTplFileName ( 'days' ) ) ?>
                    
                <div class="program__wide">
                    <?php Include ( $this->GetTplFileName ( 'timetable/program_basic' ) ) ?>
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
                
                <?php if ( $Station['seo_text'] !== '' ) : ?>
                    <div class="summary">
                        <p><?php echo $Station['seo_text']; ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>