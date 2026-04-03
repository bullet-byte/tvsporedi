<div class="content">
    <div class="content__right">
        <div class="program">
            <div class="content__list">
                <div class="content__header">                    
                    <h1><?php echo $this->c->l->Get ( 'H1Title' ) ?><?php if ( ( $SearchTag != '' ) || ( $SearchTag != ( $this->c->ml->Get ( 'SearchFieldValue' ) ) ) ): ?> <span><?php echo $SearchTag ?><?php endif ?></span></h1>
                </div>

                <?php Include ( $this->GetTplFileName ( 'days' ) ) ?>
                
                <?php if ( ( $SearchTag === '' ) || ( $SearchTag === ( $this->c->ml->Get ( 'SearchFieldValue' ) ) ) ): ?>
                    <div class="program__wide">
                        <div class="program__box--items">
                            <?php echo $this->c->l->Get ( 'EnterSearchTerm' ) ?>
                        </div>                
                    </div>
                <?php else: ?>
                
                <?php if ( $StationsTimeTable == null ): ?>
                    <div class="program__wide">
                        <div class="program__box--items">
                            <?php echo $this->c->l->Get ( 'NoResults' ) ?> <?php echo $SearchTag ?>.
                        </div>                
                    </div>
                <?php else: ?>

                <div class="program__search-results">
                    <div class="content__list">
                    <?php Include ( $this->GetTplFileName ( 'timetable/list' ) ) ?>
                    </div>
                </div>
                
                <?php endif ?>

                <?php endif ?>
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
</div>