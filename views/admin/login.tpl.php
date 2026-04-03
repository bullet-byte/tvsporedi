<!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	</head>
	<body>
		<?php if ( $Error === true ): ?>
		<div style="color: red; margin-bottom: 10px;">napačni podatki</div>
		<?php endif ?>
		<form method="post" action="">
			Uporabniško ime<br />
			<input type="text" name="txtUserName" />
			<br /><br />
			Geslo<br />
			<input type="password" name="txtPassword" />
			<br /><br />
			<input type="submit" name="btnLogin" value="prijava" />
		</form>
	</body>
</html>