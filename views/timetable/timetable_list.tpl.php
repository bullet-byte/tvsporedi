<?php if ( isset ( $weAreToday ) ): ?>
	
	<?php $now = Time (); ?>
	<?php //$now = $now + 29000; ?>
	<?php $x = count ( $TimeTableFull ); ?>
	<?php $x = $x - 1; ?>
	
	<?php if ( $x >= 0 ) : // we do not show link since we are at the begining of the schedule ?>
		<div class="ExpandableLink">že predvajano</div>
	<?php endif ?>
	
	<div class="ExpandableLinks">
	
	<?php $i = 0; foreach ( $TimeTableFull as $key => $timeTableItem ): ?>
		<?php if ( $timeTableItem['timestamp'] < $now ) : ?>
			<div class="ScheduleItem<?php if ( $i === $x ): ?> ScheduleItemLast<?php endif ?><?php if ( $i === 0 ): ?> ScheduleItemFirst<?php endif ?>">
			
				<span<?php if ( IsSet ( $timeTableItem['first'] ) && $timeTableItem['first'] == true ): ?> class="DateTimeCurrent"<?php endif ?>><?php echo $timeTableItem['time'] ?></span>
				
				<?php if ( $timeTableItem['description'] == '' or $timeTableItem['description'] == '<ul><li></li><div class="Spacer"></div><li></li><div class="Spacer"></div><li></li></ul>' ): ?>

					<?php echo strlen ($timeTableItem['title']) > 100 ? substr ($timeTableItem['title'],0,100)."..." : $timeTableItem['title']; ?>

				<?php else: ?>
				
					<a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>" class="ProgramDescriptionLink" id="ProgramDescriptionLink_<?php echo $timeTableItem['id'] ?>"><?php echo strlen ($timeTableItem['title']) > 83 ? substr ($timeTableItem['title'],0,83)."..." : $timeTableItem['title']; ?></a>
					<a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>" class="Expand" id="ProgramDescriptionImg_<?php echo $timeTableItem['id'] ?>"></a>
					<div class="ProgramDescription" id="DivProgramDescription_<?php echo $timeTableItem['id'] ?>"><?php echo StripSlashes ( $timeTableItem['description'] ) ?></div>

				<?php endif ?>
			</div>
		<?php endif ?>		
	<?php $i++; endforeach ?>
	</div>

<?php endif ?>

<?php $y = count ( $TimeTable ); ?>

<?php if ( $y == 0 ) : ?>
	<div id="NoData"><?php echo $this->c->l->Get ( 'NoDataForToday' ) ?></div>
<?php else : ?>

	<?php $i = 0; foreach ( $TimeTable as $key => $timeTableItem ): ?>
		<?php $weHaveImage = false; ?>
		<div class="ScheduleItem<?php if ( $i === 0 ): ?> ScheduleItemFirst<?php endif ?>">
		
			<span<?php if ( IsSet ( $timeTableItem['first'] ) && $timeTableItem['first'] == true ): ?> class="DateTimeCurrent"<?php endif ?>><?php echo $timeTableItem['time'] ?></span>
			
			<?php if ( $timeTableItem['description'] == '' or $timeTableItem['description'] == '<ul><li></li><div class="Spacer"></div><li></li><div class="Spacer"></div><li></li></ul>' ): ?>

				<?php echo strlen ( $timeTableItem['title']) > 100 ? substr ( $timeTableItem['title'],0,100 )."..." : $timeTableItem['title']; ?>

			<?php else: ?>
			
				<a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>" class="ProgramDescriptionLink" id="ProgramDescriptionLink_<?php echo $timeTableItem['id'] ?>"><?php echo strlen ($timeTableItem['title']) > 83 ? substr ($timeTableItem['title'],0,83)."..." : $timeTableItem['title']; ?></a>
				<a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>" class="Expand" id="ProgramDescriptionImg_<?php echo $timeTableItem['id'] ?>"></a>

				<div class="ProgramDescription" id="DivProgramDescription_<?php echo $timeTableItem['id'] ?>">
					<?php echo StripSlashes ( $timeTableItem['description'] ) ?>
					<?php if ( $timeTableItem['imdbid'] != '' && $timeTableItem['imdbyear'] != '' ) : ?>
						<?php if (@getimagesize ('http://s.spored.tv/imdb/'. $timeTableItem['imdbyear'] . '/'. $timeTableItem['imdbid'] . '.jpg' ) ) : ?>
							<?php $weHaveImage = true; ?>
							<div class="ProgramImage">
								<img src="http://s.spored.tv/imdb/<?php echo $timeTableItem['imdbyear']; ?>/<?php echo $timeTableItem['imdbid']; ?>.jpg" alt="<?php echo StripSlashes ( $timeTableItem['title'] ) ?>" title="<?php echo StripSlashes ( $timeTableItem['title'] ) ?>">								
							</div>
						<?php endif ?>
					<?php endif ?>

					<?php if ( $weHaveImage == true ) : ?>
						<a href="<?php echo $this->c->url->Program ( $timeTableItem['title'], $timeTableItem['id'] ) ?>"><?php echo $this->c->ml->Get ( 'More' ) ?></a> 
					<?php endif ?>
					
				</div>		
			<?php endif ?>
		</div>
	<?php $i++; endforeach ?>
<?php endif ?>