<?php
	session_start(); // must run before any output
?>
<!DOCTYPE html>
<html>
<head>
	<title>db check</title>
</head>
<body>
	<?php
	echo 'helo ';
	echo htmlspecialchars( $_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8' );
	 ?>
	<form action="signup.php" method="post" style="text-align: center;">
		<br><br><input type="text" name="Class_Roll" placeholder="Class Roll"><br><br>
		<input type="text" name="Bangla" placeholder="Bangla"><br><br>
		<input type="text" name="English" placeholder="English"><br><br>
		<input type="submit" name="" value="Sign Up">
	</form>



</body>
</html>