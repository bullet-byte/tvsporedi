<p>Click the button that represents the cached data you wish to delete. If you don't know what all this means you don't belong here and you should leave immediately!</p>
<hr />

<input type="button" class="btnClearByTag" value="config" rel="config" /> (delete when making changes in config files (any config file), until you do this, changes made will not take effect)
<br /><br />
<input type="button" class="btnClearByName" value="left_menu" rel="left_menu" /> (delete when making changes to 'stations' or 'stations_categories' tables)
<br /><br />
<input type="button" id="btnFlushAll" value="flush all" /> (This will flush all cached data on all memcache servers that are in the connection pool. Which means that by clicking this button you may, or may not, flush cache on ALL of our web pages)

<hr />

<?php
$percCacheHit = ((real)$CacheStatus['get_hits'] / (real)$CacheStatus['cmd_get'] * 100 );
$percCacheHit = Round ( $percCacheHit, 3 );
$percCacheMiss = 100 - $percCacheHit;

$MBRead = (real)$CacheStatus['bytes_read'] / (1024 * 1024);
$MBWrite = (real)$CacheStatus['bytes_written'] / (1024 * 1024);
$MBSize = (real)$CacheStatus['limit_maxbytes'] / (1024 * 1024);
?>
<table class="AdminTable">
	<tr>
		<td>Memcache Server version:</td>
		<td><?php echo $CacheStatus['version'] ?></td>
	</tr>
	<tr>
		<td>Process id of this server process </td>
		<td><?php echo $CacheStatus['pid'] ?></td>
	</tr>
	<tr>
		<td>Number of seconds this server has been running </td>
		<td><?php echo $CacheStatus['uptime'] ?></td>
	</tr>
	<tr>
		<td>Accumulated user time for this process </td>
		<td><?php echo $CacheStatus['rusage_user'] ?> seconds</td>
	</tr>
	<tr>
		<td>Accumulated system time for this process </td>
		<td><?php echo $CacheStatus['rusage_system'] ?> seconds</td>
	</tr>
	<tr>
		<td>Total number of items stored by this server ever since it started </td>
		<td><?php echo $CacheStatus['total_items'] ?></td>
	</tr>
	<tr>
		<td>Number of open connections </td>
		<td><?php echo $CacheStatus['curr_connections'] ?></td>
	</tr>
	<tr>
		<td>Total number of connections opened since the server started running </td>
		<td><?php echo $CacheStatus['total_connections'] ?></td>
	</tr>
	<tr>
		<td>Number of connection structures allocated by the server </td>
		<td><?php echo $CacheStatus['connection_structures'] ?></td>
	</tr>
	<tr>
		<td>Cumulative number of retrieval requests </td>
		<td><?php echo $CacheStatus['cmd_get'] ?></td>
	</tr>
	<tr>
		<td> Cumulative number of storage requests </td>
		<td><?php echo $CacheStatus['cmd_set'] ?></td>
	</tr>
	<tr>
		<td>Number of keys that have been requested and found present </td>
		<td><?php echo $CacheStatus['get_hits'] ?> (<?php echo $percCacheHit ?>%)</td>
	</tr>
	<tr>
		<td>Number of items that have been requested and not found </td>
		<td><?php echo $CacheStatus['get_misses'] ?> (<?php echo $percCacheMiss ?>%)</td>
	</tr>
	<tr>
		<td>Total number of bytes read by this server from network </td>
		<td><?php echo $MBRead ?> MB</td>
	</tr>
	<tr>
		<td>Total number of bytes sent by this server to network </td>
		<td><?php echo $MBWrite ?> MB</td>
	</tr>
	<tr>
		<td>Number of bytes this server is allowed to use for storage.</td>
		<td><?php echo $MBSize ?> MB</td>
	</tr>
	<tr>
		<td>Number of valid items removed from cache to free memory for new items.</td>
		<td><?php echo $CacheStatus['evictions'] ?></td>
	</tr>
</table>