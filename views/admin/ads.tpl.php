<form method="post" action="">
<label for="enable_ads">vklopi oglase</label> <input type="checkbox" name="enable_ads" id="enable_ads" value="1" <?php if ( Config::DbGet ( 'enable_ads', false ) == '1' ): ?> checked="checked"<?php endif ?>/>
<br /><br />
<table class="AdminTable">
	<tr>
		<th>oglas</th>
		<th>koda</th>
		<th>misc</th>
		<th>dimenzije</th>
	</tr>
	<?php foreach ( $Codes as $k => $v ): ?>
	<tr>
		<td><label for="ads_<?php echo $v ?>_code"><?php echo $v ?></label></td>
		<td><textarea name="ads_<?php echo $v ?>_code" id="ads_<?php echo $v ?>_code" rows="6" cols="50"><?php echo Config::DbGet ( 'ads_' . $v . '_code', false ) ?></textarea></td>
		<td>
			<label for="ads_<?php echo $v ?>_show">prikazuj:</label> <input type="checkbox" name="ads_<?php echo $v ?>_show" id="ads_<?php echo $v ?>_show" value="1" <?php if ( Config::DbGet ( 'ads_' . $v . '_show', false ) == '1' ): ?> checked="checked"<?php endif ?>/><br />
			<label for="ads_<?php echo $v ?>_iframe">iframe:</label> <input type="checkbox" name="ads_<?php echo $v ?>_iframe" id="ads_<?php echo $v ?>_iframe" value="1" <?php if ( Config::DbGet ( 'ads_' . $v . '_iframe', false ) == '1' ): ?> checked="checked"<?php endif ?>/>
		</td>
		<td>
			<label for="ads_<?php echo $v ?>_width">širina:</label> <input type="text" name="ads_<?php echo $v ?>_width" id="ads_<?php echo $v ?>_width" value="<?php echo Config::DbGet ( 'ads_' . $v . '_width', false ) ?>" /><br />
			<label for="ads_<?php echo $v ?>_height">višina:</label> <input type="text" name="ads_<?php echo $v ?>_height" id="ads_<?php echo $v ?>_height" value="<?php echo Config::DbGet ( 'ads_' . $v . '_height', false ) ?>" />
		</td>
	</tr>
	<?php endforeach ?>
</table>
<br />
<input type="submit" name="btnSave" value="shrani" />
</form>