<div class="program__box--items">
<?php if ( isset ( $weAreToday ) ): ?>
	
	<?php $now = Time (); ?>
	<?php //$now = $now + 29000; ?>
	<?php $x = count ( $TimeTableFull ); ?>
	<?php $x = $x - 1; ?>
	
	<?php if ( $x >= 0 ) : // we do not show link since we are at the begining of the schedule ?>
		<a href="#" id="expandable-link">že predvajano</a>
	<?php endif ?>
	
	<div class="expandable">
        <ul>
        
        <?php $i = 0; foreach ( $TimeTableFull as $key => $timeTableItem ): ?>
            <?php if ( $timeTableItem['timestamp'] < $now ) : ?>
                <li>
                    <div class="program__box--title">
                    
                        <span class="time <?php if ( IsSet ( $timeTableItem['first'] ) && $timeTableItem['first'] == true ): ?>current<?php endif ?>"><?php echo $timeTableItem['time'] ?></span>
                        
                        <?php if ( $timeTableItem['description'] == '' or $timeTableItem['description'] == '<ul><li></li><div class="Spacer"></div><li></li><div class="Spacer"></div><li></li></ul>' ): ?>

                            <?php echo strlen ($timeTableItem['title']) > 100 ? substr ($timeTableItem['title'],0,100)."..." : $timeTableItem['title']; ?>

                        <?php else: ?>
                        
                            <a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>" class="ProgramDescriptionLink" id="ProgramDescriptionLink_<?php echo $timeTableItem['id'] ?>"><?php echo strlen ($timeTableItem['title']) > 83 ? substr ($timeTableItem['title'],0,83)."..." : $timeTableItem['title']; ?></a>
                            <span class="more__info">+</span>
                    </div>
                            
                    <div class="program__text">
                        <?php echo StripSlashes ( $timeTableItem['description'] ) ?>
                    </div>

                <?php endif ?>
                    
                </li>
            <?php endif ?>		
        <?php $i++; endforeach ?>
        </ul>
	</div>

<?php endif ?>

<?php $y = count ( $TimeTable ); ?>

<?php if ( $y == 0 ) : ?>
	<div id="NoData"><?php echo $this->c->l->Get ( 'NoDataForToday' ) ?></div>
<?php else : ?>

    <ul>
        <?php $i = 0; foreach ( $TimeTable as $key => $timeTableItem ): ?>
            
            <?php // image check ?>
            <?php $weHaveImage = false; ?>
            <?php if ( $timeTableItem['imdbid'] != '' && $timeTableItem['imdbyear'] != '' && @getimagesize ('https://s.spored.tv/imdb/'. $timeTableItem['imdbyear'] . '/'. $timeTableItem['imdbid'] . '.jpg' )) : ?>
                <?php $weHaveImage = true; ?>
            <?php endif; ?>
            <li>
                <div class="program__box--title">
                    
                    <span class="time <?php if ( IsSet ( $timeTableItem['first'] ) && $timeTableItem['first'] == true ): ?>current<?php endif ?>"><?php echo $timeTableItem['time'] ?></span>
                    
                    <?php if ( $timeTableItem['description'] == '' or $timeTableItem['description'] == '<ul><li></li><div class="Spacer"></div><li></li><div class="Spacer"></div><li></li></ul>' ): ?>

                        <?php echo strlen ( $timeTableItem['title']) > 100 ? substr ( $timeTableItem['title'],0,100 )."..." : $timeTableItem['title']; ?>

                    <?php else: ?>
                    
                        <a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>"><?php echo strlen ($timeTableItem['title']) > 83 ? substr ($timeTableItem['title'],0,83)."..." : $timeTableItem['title']; ?></a>
                        <span class="more__info">+</span>
                </div>
                
                <div class="program__text" id="DivProgramDescription_<?php echo $timeTableItem['id'] ?>">
                    <div class="program__text--section">
                        <div class="program__text--content">
                        <?php echo StripSlashes ( $timeTableItem['description'] ); ?>
                        <?php if ( $weHaveImage == true ) : ?>
                            <a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>"><?php echo $this->c->ml->Get ( 'More' ) ?></a> 
                        <?php endif ?>	
                        </div>
                    </div>
                    <?php if ( $weHaveImage == true ) : ?>
                        <a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>" class="img"><img loading="lazy" src="https://s.spored.tv/imdb/<?php echo $timeTableItem['imdbyear']; ?>/<?php echo $timeTableItem['imdbid']; ?>.jpg" alt="<?php echo StripSlashes ( $timeTableItem['title'] ) ?>" title="<?php echo StripSlashes ( $timeTableItem['title'] ) ?>"></a>
                    <?php endif ?>
                </div>
                <?php endif ?>
                
            </li>
        <?php $i++; endforeach ?>
    </ul>

<?php endif ?>
</div>