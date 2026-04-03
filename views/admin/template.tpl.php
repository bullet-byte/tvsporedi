<!DOCTYPE html>
<html>
	<head>
		<title>spored admin</title>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	</head>
	<body>
		<table>
			<tr>
				<td valign="top">
					<ul id="Menu">
						<li><a href="<?php echo $this->c->urlConfig['Base'] ?>admin">domov</a></li>
						<li><a href="<?php echo $this->c->urlConfig['Base'] ?>action/admin_Ads/Default">oglasi</a></li>
					</ul>
				</td>
				<td valign="top" id="Content">
					<?php echo $MainContent ?>
				</td>
			</tr>
		</table>
	</body>
</html>