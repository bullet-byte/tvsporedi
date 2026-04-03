<h2 id="StationsOrderInstructions"><?php echo $this->c->l->Get ( 'StationsOrderInstructions' ) ?></h2>

<ul id="SortableList">
<?php foreach ( $Stations as $key => $station ): ?>

<li id="SortedStations_<?php echo $station['id'] ?>"><input type="checkbox" class="VisibleStationCheckBox" name="VisibleStations[]" value="<?php echo $station['id'] ?>" <?php if ( In_Array ( $station['id'], $VisibleStations ) ) echo 'checked="checked" '; ?>/><div class="stationSelect"> <span id="White_<?php echo $station['url_title'] ?>"></span> <label><?php echo $station['title'] ?></label></div><span class="icon-move"></span></li>

<?php endforeach ?>
</ul>

<div id="SaveOrderButtons">
	<input type="button" id="btnStationsSaveOrder" value="<?php echo $this->c->l->Get ( 'StationsSaveOrderButton' ) ?>" />
	<div>
		<a href="#" id="ResetOrderLink"><?php echo $this->c->l->Get ( 'Reset' ) ?></a> | <a href="#" id="CancelSaveOrderLink"><?php echo $this->c->l->Get ( 'Cancel' ) ?></a>
	</div>
</div>